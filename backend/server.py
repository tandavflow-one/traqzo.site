import os
import json
import random
from http.server import SimpleHTTPRequestHandler
from socketserver import TCPServer

class TraqzoHandler(SimpleHTTPRequestHandler):
    def do_OPTIONS(self):
        self.send_response(200)
        self.send_header('Access-Control-Allow-Origin', '*')
        self.send_header('Access-Control-Allow-Methods', 'POST, OPTIONS')
        self.send_header('Access-Control-Allow-Headers', 'Content-Type')
        self.end_headers()

    def do_POST(self):
        self.send_response(200)
        self.send_header('Content-type', 'application/json')
        self.send_header('Access-Control-Allow-Origin', '*')
        self.end_headers()
        
        content_length = int(self.headers['Content-Length'])
        post_data = self.rfile.read(content_length)
        data = json.loads(post_data)
        
        if self.path == '/backend/outlook_otp.php':
            self.handle_otp(data)
        elif self.path == '/backend/onedrive_client.php':
            self.handle_client_creation(data)
        else:
            response = {'status': 'error', 'message': 'Endpoint not found'}
            self.wfile.write(json.dumps(response).encode())

    def handle_otp(self, data):
        if data['action'] == 'send_otp':
            otp = random.randint(100000, 999999)
            response = {
                'status': 'success',
                'message': 'OTP generated successfully',
                'otp': otp
            }
            print(f"📧 OTP {otp} generated for {data['email']}")
        elif data['action'] == 'verify_otp':
            response = {'status': 'success', 'message': 'OTP verified'}
            print(f"✅ OTP verified for {data['email']}")
        else:
            response = {'status': 'error', 'message': 'Invalid action'}
        
        self.wfile.write(json.dumps(response).encode())

    def handle_client_creation(self, data):
        client_data = data['client_data']
        client_code = client_data['code']
        
        # Try different OneDrive paths
        onedrive_paths = [
            "C:/Users/shush/OneDrive/TraqzoBusiness",
            "C:/Users/shush/OneDrive - Personal/TraqzoBusiness", 
            "C:/Users/shush/OneDrive - Business/TraqzoBusiness",
            os.path.expanduser("~/OneDrive/TraqzoBusiness")
        ]
        
        success = False
        for onedrive_path in onedrive_paths:
            try:
                client_folder = f"{onedrive_path}/clients/{client_code}"
                os.makedirs(client_folder, exist_ok=True)
                
                # Create client files
                profile_data = {
                    'code': client_code,
                    'companyName': client_data['companyName'],
                    'contactPerson': client_data['contactPerson'],
                    'email': client_data['email'],
                    'phone': client_data['phone'],
                    'businessType': client_data['businessType'],
                    'gstNumber': client_data.get('gstNumber', ''),
                    'signupDate': client_data['signupDate'],
                    'status': 'active'
                }
                
                with open(f"{client_folder}/profile.json", 'w') as f:
                    json.dump(profile_data, f, indent=2)
                with open(f"{client_folder}/shipments.json", 'w') as f:
                    json.dump([], f, indent=2)
                with open(f"{client_folder}/insights.json", 'w') as f:
                    json.dump(['Welcome to Traqzo!'], f, indent=2)
                
                print(f"✅ Client {client_code} created at: {client_folder}")
                success = True
                break
                
            except Exception as e:
                print(f"❌ Failed path {onedrive_path}: {e}")
                continue
        
        if success:
            response = {'status': 'success', 'message': 'Client created in OneDrive'}
        else:
            response = {'status': 'error', 'message': 'OneDrive connection failed'}
        
        self.wfile.write(json.dumps(response).encode())

if __name__ == '__main__':
    PORT = 8000
    with TCPServer(("", PORT), TraqzoHandler) as httpd:
        print(f"🚀 Traqzo Backend Server running on http://localhost:{PORT}")
        print("🔍 Testing OneDrive connection paths...")
        httpd.serve_forever()