"""Optional local integration test. Run against a disposable XAMPP database.
Requires Python 3 only. Creates one test record (remove it in phpMyAdmin after testing); never uses real data."""
import urllib.request as u
import urllib.parse as p
import urllib.error
import http.cookiejar
import re
import base64
import secrets
import sys
from html import unescape

base=(sys.argv[1] if len(sys.argv)>1 else 'http://localhost/college-admission/').rstrip('/')+'/'
def client():
    return u.build_opener(u.HTTPCookieProcessor(http.cookiejar.CookieJar()))
student, anonymous=client(),client()
def call(c,route,data=None,headers=None):
    req=u.Request(base+route,data=data,headers=headers or {})
    try:
        with c.open(req,timeout=30) as r:return r.status,r.geturl(),r.read()
    except urllib.error.HTTPError as e:return e.code,e.geturl(),e.read()
def token(body):
    m=re.search(rb'name="csrf" value="([^"]+)"',body)
    assert m,'CSRF form token missing'
    return unescape(m.group(1).decode())
def post(c,route,data):
    return call(c,route,p.urlencode(data).encode(),{'Content-Type':'application/x-www-form-urlencoded'})
def expect(value,msg):
    if not value:raise AssertionError(msg)
    print('PASS:',msg)
name='Smoke Test '+secrets.token_hex(4)
status,_,body=call(student,'apply.php')
expect(status==200,'application form loads')
entry={'csrf':token(body),'name':name,'dob':'2006-06-15','gender':'Male','email':'test@example.com','phone':'9876543210','address':'Demo address','course1':'CSE','course2':'ISE','sslc_marks':'550','sslc_total':'625','puc_marks':'510','puc_total':'600','declare':'1','objective':'Demo','skills':'HTML','languages':'English','interests':'Reading'}
png=base64.b64decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jRZkAAAAASUVORK5CYII=')
boundary='smoke'+secrets.token_hex(8)
parts=[]
for k,v in entry.items():
    parts.append(f'--{boundary}\r\nContent-Disposition: form-data; name="{k}"\r\n\r\n{v}\r\n'.encode())
for k in ['photo','sslc_doc','puc_doc']:
    parts.append(f'--{boundary}\r\nContent-Disposition: form-data; name="{k}"; filename="dummy.png"\r\nContent-Type: image/png\r\n\r\n'.encode()+png+b'\r\n')
parts.append(f'--{boundary}--\r\n'.encode())
status,url,body=call(student,'process.php',b''.join(parts),{'Content-Type':'multipart/form-data; boundary='+boundary})
expect(status==200 and 'confirmation.php' in url and name.encode() in body,'database submission and confirmation')
m=re.search(rb'ADM-[a-f0-9]{16}',body);assert m,'missing application reference';ref=m.group().decode()
print('Disposable application ID:',ref)
expect(name.encode() in call(student,'resume.php')[2],'submitted resume')
expect(name.encode() in call(student,'biodata.php')[2],'submitted bio-data')
expect(call(student,'photo.php')[2]==png,'student photo')
expect(call(anonymous,'photo.php')[0]==404,'anonymous photo denied')
expect(name.encode() not in call(anonymous,'resume.php')[2],'anonymous resume does not reveal submitted profile')
expect(call(anonymous,'admin.php')[0]==404,'removed dashboard route returns 404')
expect(call(anonymous,'admin-login.php')[0]==404,'removed login route returns 404')
expect(call(anonymous,'admin-document.php?id='+ref+'&kind=photo')[0]==404,'removed document route returns 404')
expect(call(student,'process.php')[0]==405,'GET processing blocked')
expect(post(student,'process.php',{'csrf':'bad'})[0]==403,'invalid CSRF blocked')
print('Smoke checks passed. Test record remains in MySQL; delete only the printed reference in phpMyAdmin if desired.')
