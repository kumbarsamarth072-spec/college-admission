from pathlib import Path
import re
root=Path(__file__).resolve().parent.parent
files={p.name:p.read_text() for p in root.glob('*.php')}
for route in ['index.php','apply.php','resume.php','biodata.php','confirmation.php','process.php','photo.php']:
    assert route in files, route
assert not any(name.startswith('admin') or name in ['create-admin.php','logout.php'] for name in files)
for name,content in files.items():
    assert not re.search(r'admin(?:-login|-action|-document|-edit|-view)?\.php|admin_only\(|is_admin\(',content),name
    for target in re.findall(r"""(?:require(?:_once)?\s+__DIR__\s*\.\s*['"]/)([a-zA-Z0-9.-]+\.php)""",content):
        assert target=='config.local.php' or (root/target).is_file(),(name,target)
schema=(root/'database.sql').read_text()
assert re.findall(r'CREATE TABLE IF NOT EXISTS (\w+)',schema)==['applications','documents']
assert 'ON DELETE CASCADE' in schema and 'MEDIUMBLOB' in schema
assert 'beginTransaction()' in files['process.php'] and 'rollBack()' in files['process.php']
assert 'require_post()' in files['process.php'] and 'PDO::ATTR_EMULATE_PREPARES=>false' in files['db.php']
assert 'application_id' in files['photo.php'] and "kind='photo'" in files['photo.php']
assert "PHP_SAPI!=='cli'" in files['migrate-v2.php']
assert 'pdo_mysql' in (root/'Dockerfile').read_text()
print('PASS: student routes, no admin routes or schema, database, transaction, protected photo, CSRF and Docker source checks.')
