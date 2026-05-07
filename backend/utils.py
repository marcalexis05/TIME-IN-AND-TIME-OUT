import os
import random
import string
import requests
import bcrypt
from datetime import datetime, timedelta
from jose import JWTError, jwt
from dotenv import load_dotenv

load_dotenv()

# Password context removed in favor of direct bcrypt usage

SECRET_KEY = os.getenv("SECRET_KEY", "your-secret-key-here-for-jwt")
ALGORITHM = "HS256"
ACCESS_TOKEN_EXPIRE_MINUTES = 30

BACKENDLESS_APP_ID = "9B5C3816-6C69-4C3D-8894-2702DB38DF03"
BACKENDLESS_REST_API_KEY = "DBD77FA4-061D-4CEE-86F3-94E053BC8E34"

def verify_password(plain_password, hashed_password):
    if isinstance(hashed_password, str):
        hashed_password = hashed_password.encode('utf-8')
    return bcrypt.checkpw(plain_password.encode('utf-8'), hashed_password)

def get_password_hash(password):
    salt = bcrypt.gensalt()
    return bcrypt.hashpw(password.encode('utf-8'), salt).decode('utf-8')

def create_access_token(data: dict, expires_delta: timedelta | None = None):
    to_encode = data.copy()
    if expires_delta:
        expire = datetime.utcnow() + expires_delta
    else:
        expire = datetime.utcnow() + timedelta(minutes=15)
    to_encode.update({"exp": expire})
    encoded_jwt = jwt.encode(to_encode, SECRET_KEY, algorithm=ALGORITHM)
    return encoded_jwt

def generate_verification_code(length=6):
    return ''.join(random.choices(string.digits, k=length))

def send_verification_email(to_email: str, code: str):
    url = f"https://api.backendless.com/{BACKENDLESS_APP_ID}/{BACKENDLESS_REST_API_KEY}/messaging/email"
    payload = {
        "subject": "Your Verification Code - Time In and Time Out",
        "bodyparts": {
            "textmessage": f"Hello,\n\nYour verification code is: {code}\n\nPlease enter this code to complete your registration."
        },
        "to": [to_email]
    }
    try:
        response = requests.post(url, json=payload)
        response.raise_for_status()
        print(f"Verification email sent to {to_email}")
        return True
    except Exception as e:
        print(f"Failed to send email: {e}")
        return False
