import ftplib
import os
import sys

ftp_host = 'ftpupload.net'
ftp_user = 'if0_41716695'
ftp_pass = 'ETmVu1FFxS0'
local_dir = r'c:\xampp\htdocs\Airlines-Management-System-master\HTML, PHP Files'
remote_dir = 'htdocs'

print(f"Connecting to {ftp_host}...")
try:
    ftp = ftplib.FTP(ftp_host, ftp_user, ftp_pass)
    ftp.cwd(remote_dir)
    print("Successfully connected and entered htdocs directory.")
    
    files = os.listdir(local_dir)
    total = len(files)
    count = 0
    for file in files:
        count += 1
        local_path = os.path.join(local_dir, file)
        if os.path.isfile(local_path):
            with open(local_path, 'rb') as f:
                print(f"[{count}/{total}] Uploading {file}...")
                ftp.storbinary(f"STOR {file}", f)
    
    ftp.quit()
    print("Upload completed successfully!")
except Exception as e:
    print("Error during upload:", e)
    sys.exit(1)
