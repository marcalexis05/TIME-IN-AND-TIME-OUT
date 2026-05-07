from fastapi import FastAPI, HTTPException, Header
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel
from typing import Optional
import requests
import os
from datetime import datetime

app = FastAPI(title="TimeTracker API – Backendless Backend")

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# ── Backendless Config ─────────────────────────────────────────────
APP_ID       = os.getenv("BACKENDLESS_APP_ID",       "9B5C3816-6C69-4C3D-8894-2702DB38DF03")
REST_API_KEY = os.getenv("BACKENDLESS_REST_API_KEY", "DBD77FA4-061D-4CEE-86F3-94E053BC8E34")
BASE_URL     = f"https://api.backendless.com/{APP_ID}/{REST_API_KEY}"

# ── Helpers ────────────────────────────────────────────────────────
def bl_headers(user_token: str = None):
    h = {"Content-Type": "application/json"}
    if user_token:
        h["user-token"] = user_token
    return h

def validate_token(user_token: str) -> dict:
    """Validate Backendless user token and return user info."""
    r = requests.get(f"{BASE_URL}/users/isvalidusertoken/{user_token}")
    if not r.ok or not r.json():
        raise HTTPException(status_code=401, detail="Invalid or expired session. Please log in again.")
    
    r2 = requests.get(f"{BASE_URL}/users/me", headers=bl_headers(user_token))
    if not r2.ok:
        raise HTTPException(status_code=401, detail="Could not retrieve user info.")
    return r2.json()

# ── Endpoints ──────────────────────────────────────────────────────

@app.get("/")
def root():
    return {"status": "ok", "message": "TimeTracker API is running."}

@app.post("/time-in")
def time_in(user_token: str = Header(..., alias="user-token")):
    user = validate_token(user_token)
    user_id    = user["objectId"]
    user_email = user.get("email", "")

    # Check for open session
    where = f"userId%20%3D%20%27{user_id}%27%20AND%20timeOut%20is%20null"
    r = requests.get(f"{BASE_URL}/data/TimeLogs?where={where}&pageSize=1", headers=bl_headers(user_token))
    if r.ok and len(r.json()) > 0:
        raise HTTPException(status_code=400, detail="You are already clocked in.")

    payload = {
        "userId": user_id,
        "userEmail": user_email,
        "timeIn": int(datetime.utcnow().timestamp() * 1000)
    }
    r2 = requests.post(f"{BASE_URL}/data/TimeLogs", json=payload, headers=bl_headers(user_token))
    if not r2.ok:
        raise HTTPException(status_code=500, detail=f"Failed to record time in: {r2.text}")
    return {"message": "Clocked in successfully!", "log": r2.json()}

@app.post("/time-out")
def time_out(user_token: str = Header(..., alias="user-token")):
    user = validate_token(user_token)
    user_id = user["objectId"]

    # Find open session
    where = f"userId%20%3D%20%27{user_id}%27%20AND%20timeOut%20is%20null"
    r = requests.get(
        f"{BASE_URL}/data/TimeLogs?where={where}&pageSize=1&sortBy=created%20DESC",
        headers=bl_headers(user_token)
    )
    if not r.ok or len(r.json()) == 0:
        raise HTTPException(status_code=400, detail="You must clock in first.")

    log = r.json()[0]
    log["timeOut"] = int(datetime.utcnow().timestamp() * 1000)

    r2 = requests.put(f"{BASE_URL}/data/TimeLogs/{log['objectId']}", json=log, headers=bl_headers(user_token))
    if not r2.ok:
        raise HTTPException(status_code=500, detail=f"Failed to record time out: {r2.text}")
    return {"message": "Clocked out successfully!", "log": r2.json()}

@app.get("/logs")
def get_logs(user_token: str = Header(..., alias="user-token")):
    user = validate_token(user_token)
    user_id = user["objectId"]

    where = f"userId%20%3D%20%27{user_id}%27"
    r = requests.get(
        f"{BASE_URL}/data/TimeLogs?where={where}&pageSize=100&sortBy=created%20DESC",
        headers=bl_headers(user_token)
    )
    if not r.ok:
        raise HTTPException(status_code=500, detail="Failed to fetch logs.")
    return r.json()
