import base64, hashlib, hmac, json, os, time
from functools import wraps
from flask import Flask, jsonify, request, render_template, redirect, url_for, make_response
import pymysql

app = Flask(__name__)
app.config['SECRET_KEY'] = os.getenv('STTI_SESSION_SECRET', 'dev-only-secret')
DB = dict(host=os.getenv('DB_HOST','db'), user=os.getenv('DB_USER','root'), password=os.getenv('DB_PASSWORD','stti_root_db'), database=os.getenv('DB_NAME','stti_db'))
FLAG1 = '/opt/stti/flags/flag1.txt'


def db():
    return pymysql.connect(**DB, cursorclass=pymysql.cursors.DictCursor, autocommit=True)


def b64e(data: bytes) -> str:
    return base64.urlsafe_b64encode(data).rstrip(b'=').decode()


def b64d(value: str) -> bytes:
    return base64.urlsafe_b64decode(value + '=' * (-len(value) % 4))


def issue_token(user_id, username, role, ttl=7200):
    payload = {'uid': user_id, 'username': username, 'role': role, 'iat': int(time.time()), 'exp': int(time.time()) + ttl, 'v': 1}
    raw = b64e(json.dumps(payload, separators=(',', ':'), sort_keys=True).encode())
    sig = hmac.new(app.config['SECRET_KEY'].encode(), raw.encode(), hashlib.sha256).hexdigest()
    return raw + '.' + sig


def verify_token(token):
    try:
        raw, sig = token.split('.', 1)
        expected = hmac.new(app.config['SECRET_KEY'].encode(), raw.encode(), hashlib.sha256).hexdigest()
        if not hmac.compare_digest(sig, expected):
            return None
        payload = json.loads(b64d(raw))
        if int(payload.get('exp', 0)) < int(time.time()):
            return None
        return payload
    except Exception:
        return None


def current_user():
    token = request.cookies.get('stti_session')
    if not token:
        auth = request.headers.get('Authorization','')
        if auth.lower().startswith('bearer '):
            token = auth[7:].strip()
    return verify_token(token) if token else None


def api_auth(fn):
    @wraps(fn)
    def wrapper(*args, **kwargs):
        user = current_user()
        if not user:
            return jsonify(success=False, error={'code':'UNAUTHORIZED','message':'Authentication required'}), 401
        request.user = user
        return fn(*args, **kwargs)
    return wrapper


def admin_only(fn):
    @wraps(fn)
    @api_auth
    def wrapper(*args, **kwargs):
        if request.user.get('role') != 'admin':
            return jsonify(success=False, error={'code':'FORBIDDEN','message':'Administrative privileges required'}), 403
        return fn(*args, **kwargs)
    return wrapper


@app.get('/')
def home():
    if current_user():
        return redirect(url_for('dashboard'))
    return render_template('landing.html')

@app.get('/api')
def api_root_redirect():
    # Discovery marker: lets directory enumeration reveal the API entry point.
    return redirect('/api/', code=301)


@app.get('/api/')
def api_root():
    # Discovery marker: exposes the API version tree without leaking endpoint details.
    return redirect('/api/v1/', code=301)


@app.get('/api/v1/')
def api_v1_root():
    # Discovery marker for the versioned API namespace.
    return jsonify(success=True, data={
        'service': 'STTI Operations API',
        'version': 'v1',
        'status': 'online'
    })


@app.get('/api/v1/auth/')
def api_auth_root():
    return jsonify(success=True, data={'service': 'authentication', 'version': 'v1'})


@app.get('/api/v1/operations/')
def api_operations_root():
    return jsonify(success=True, data={'service': 'operations', 'version': 'v1'})


# Discovery breadcrumb for the legacy migration branch.
# A common wordlist can find "legacy" under /operations/, then the redirect
# reveals the real legacy export endpoint without requiring "legacy-export"
# to exist as a literal word in the player's wordlist.
@app.get('/api/v1/operations/legacy/')
@api_auth
def api_operations_legacy_root():
    return redirect('/api/v1/operations/legacy-export', code=302)


@app.get('/api/v1/admin/')
def api_admin_root():
    return jsonify(success=True, data={'service': 'administration', 'version': 'v1'})


@app.get('/login')
def login_page():
    return render_template('login.html')

@app.get('/register')
def register_page():
    return render_template('register.html')

@app.get('/dashboard')
def dashboard():
    user = current_user()
    if not user: return redirect('/login')
    return render_template('dashboard.html', user=user)

@app.get('/admin')
def admin_page():
    user = current_user()
    if not user: return redirect('/login')
    if user.get('role') != 'admin': return render_template('error.html', code=403, message='Administrative privileges required'), 403
    return render_template('admin.html', user=user)

@app.get('/profile')
def profile_page():
    user = current_user()
    if not user: return redirect('/login')
    return render_template('profile.html', user=user)

@app.post('/api/v1/auth/register')
def api_register():
    data = request.get_json(silent=True) or {}
    username = str(data.get('username','')).strip()
    email = str(data.get('email','')).strip().lower()
    password = str(data.get('password',''))
    if len(username) < 3 or len(password) < 8 or '@' not in email:
        return jsonify(success=False, error={'code':'VALIDATION_ERROR','message':'Username, email and password do not meet requirements'}), 400
    digest = hashlib.sha256(password.encode()).hexdigest()
    try:
        conn = db()
        with conn.cursor() as c:
            c.execute('INSERT INTO users (username,email,password,role) VALUES (%s,%s,%s,%s)', (username,email,digest,'user'))
            uid = c.lastrowid
            c.execute('INSERT INTO audit_logs (username,action,details) VALUES (%s,%s,%s)', (username,'register','Account created'))
        conn.close()
        token = issue_token(uid, username, 'user')
        return jsonify(success=True, data={'access_token':token,'token_type':'Bearer','expires_in':7200,'user':{'id':uid,'username':username,'role':'user'}}), 201
    except pymysql.err.IntegrityError:
        return jsonify(success=False, error={'code':'ACCOUNT_EXISTS','message':'Username or email already registered'}), 409

@app.post('/api/v1/auth/login')
def api_login():
    data = request.get_json(silent=True) or {}
    username = str(data.get('username','')).strip()
    password = str(data.get('password',''))
    digest = hashlib.sha256(password.encode()).hexdigest()
    conn = db()
    with conn.cursor() as c:
        c.execute('SELECT id,username,email,role FROM users WHERE username=%s AND password=%s', (username,digest))
        user = c.fetchone()
        if user:
            c.execute('INSERT INTO audit_logs (username,action,details) VALUES (%s,%s,%s)', (username,'login','Successful authentication'))
    conn.close()
    if not user:
        return jsonify(success=False, error={'code':'INVALID_CREDENTIALS','message':'Invalid credentials'}), 401
    token = issue_token(user['id'],user['username'],user['role'])
    resp = jsonify(success=True, data={'access_token':token,'token_type':'Bearer','expires_in':7200,'user':{'id':user['id'],'username':user['username'],'role':user['role']}})
    resp.set_cookie('stti_session', token, httponly=True, samesite='Lax', max_age=7200)
    return resp

@app.post('/api/v1/auth/logout')
def api_logout():
    resp = jsonify(success=True, data={'message':'Signed out'})
    resp.delete_cookie('stti_session')
    return resp

@app.get('/api/v1/auth/me')
@api_auth
def api_me():
    u=request.user
    return jsonify(success=True,data={'user':u})

@app.get('/api/v1/profile')
@api_auth
def api_profile():
    conn=db()
    with conn.cursor() as c:
        c.execute('SELECT id,username,email,role,created_at FROM users WHERE id=%s',(request.user['uid'],))
        user=c.fetchone()
    conn.close()
    return jsonify(success=True,data={'profile':user})

@app.get('/api/v1/operations')
@api_auth
def api_operations():
    conn=db()
    with conn.cursor() as c:
        c.execute('SELECT id,code,name,status,owner,updated_at FROM migrations ORDER BY id DESC')
        rows=c.fetchall()
    conn.close()
    return jsonify(success=True,data={'items':rows})

@app.get('/api/v1/operations/<int:mid>')
@api_auth
def api_operation(mid):
    conn=db()
    with conn.cursor() as c:
        c.execute('SELECT id,code,name,status,owner,description,updated_at FROM migrations WHERE id=%s',(mid,))
        row=c.fetchone()
    conn.close()
    return jsonify(success=True,data={'operation':row}) if row else (jsonify(success=False,error={'code':'NOT_FOUND','message':'Migration not found'}),404)

@app.get('/api/v1/notifications')
@api_auth
def api_notifications():
    conn=db()
    with conn.cursor() as c:
        c.execute('SELECT id,title,body,level,created_at FROM notifications WHERE audience=%s OR audience=%s ORDER BY id DESC',(request.user['role'],'all'))
        rows=c.fetchall()
    conn.close()
    return jsonify(success=True,data={'items':rows})

@app.get('/api/v1/operations/legacy-export')
@api_auth
def legacy_export():
    # INTENTIONAL LAB FLAW: a legacy migration export exposes a serialized privileged session
    # inside an internal diagnostic object. The token is signed; replaying it is the intended path.
    conn=db()
    with conn.cursor() as c:
        c.execute("SELECT id,username,email,role FROM users WHERE username='admin' LIMIT 1")
        admin=c.fetchone()
    conn.close()
    leaked = issue_token(admin['id'],admin['username'],admin['role'])
    export = {
        'export_version':'legacy-2.7',
        'migration':'NB-MIG-2026-04',
        'generated_for':request.user['username'],
        'records':[
            {'type':'migration','status':'retained','host':'northbridge-app01'},
            {'type':'operator','name':'michael','status':'archived'},
            {'type':'diagnostic','name':'session-cache','value':{'format':'stti-session-v1','support_session':leaked}}
        ]
    }
    return jsonify(success=True,data={'export':export})

@app.get('/api/v1/admin/dashboard')
@admin_only
def admin_dashboard_api():
    conn=db()
    with conn.cursor() as c:
        c.execute('SELECT COUNT(*) AS n FROM users'); users=c.fetchone()['n']
        c.execute('SELECT COUNT(*) AS n FROM audit_logs'); audits=c.fetchone()['n']
        c.execute('SELECT id,username,action,details,created_at FROM audit_logs ORDER BY id DESC LIMIT 10'); recent=c.fetchall()
    conn.close()
    return jsonify(success=True,data={'metrics':{'users':users,'audit_events':audits},'recent_audit':recent})

@app.get('/api/v1/admin/users')
@admin_only
def admin_users():
    conn=db()
    with conn.cursor() as c:
        c.execute('SELECT id,username,email,role,created_at FROM users ORDER BY id')
        rows=c.fetchall()
    conn.close()
    return jsonify(success=True,data={'items':rows})

@app.get('/api/v1/admin/audit')
@admin_only
def admin_audit():
    conn=db()
    with conn.cursor() as c:
        c.execute('SELECT id,username,action,details,created_at FROM audit_logs ORDER BY id DESC LIMIT 100')
        rows=c.fetchall()
    conn.close()
    return jsonify(success=True,data={'items':rows})

@app.get('/api/v1/admin/migrations')
@admin_only
def admin_migrations():
    conn=db()
    with conn.cursor() as c:
        c.execute('SELECT id,code,name,status,owner,description,updated_at FROM migrations ORDER BY id DESC')
        rows=c.fetchall()
    conn.close()
    return jsonify(success=True,data={'items':rows})

@app.get('/api/v1/admin/preview')
@admin_only
def admin_preview():
    # INTENTIONAL LAB FLAW: user-controlled Jinja template is evaluated server-side.
    supplied=request.args.get('template','Migration report for {{ user }}')
    html=render_template('preview_shell.html', rendered=render_template_string_unsafe(supplied, user=request.user['username']))
    return jsonify(success=True,data={'preview':html})

# Kept separate to make the vulnerable sink obvious during lab source review.
def render_template_string_unsafe(source, **ctx):
    from flask import render_template_string
    return render_template_string(source, **ctx)

@app.get('/api/v1/flag1')
@api_auth
def flag1():
    return jsonify(success=True,data={'flag':open(FLAG1).read()})

@app.errorhandler(404)
def not_found(e):
    if request.path.startswith('/api/'):
        return jsonify(success=False,error={'code':'NOT_FOUND','message':'Endpoint not found'}),404
    return render_template('error.html',code=404,message='The requested resource could not be found.'),404

if __name__ == '__main__':
    app.run(host='0.0.0.0',port=80)
