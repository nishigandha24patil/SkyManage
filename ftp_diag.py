import ftplib
import sys

def test_ftp(user, password):
    host = 'ftpupload.net'
    print(f"Testing FTP for {user} with password {password}...")
    try:
        ftp = ftplib.FTP(host, timeout=10)
        ftp.login(user, password)
        print(f"SUCCESS with password {password}")
        print("Remote files in root:", ftp.nlst())
        ftp.quit()
        return True
    except Exception as e:
        print(f"FAILED with password {password}: {e}")
        return False

user = 'if0_41716695'
passwords_to_try = [
    'ETmVu1FFxSO',
    'ETmVulFFxSO',
    'ETmVuIFFxSO',
    'ETmVu1FFxS0',
    'ETmVulFFxS0',
    'ETmVuIFFxS0'
]

for p in passwords_to_try:
    if test_ftp(user, p):
        sys.exit(0)

sys.exit(1)
