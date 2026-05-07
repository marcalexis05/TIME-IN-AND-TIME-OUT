from sqlalchemy import Boolean, Column, Integer, String, DateTime, ForeignKey
from sqlalchemy.orm import relationship
from database import Base
import datetime

class User(Base):
    __tablename__ = "users"

    id = Column(Integer, primary_key=True, index=True)
    email = Column(String, unique=True, index=True)
    hashed_password = Column(String)
    is_active = Column(Boolean, default=False) # Will be True after email verification
    verification_code = Column(String, nullable=True)
    
    logs = relationship("TimeLog", back_populates="owner")

class TimeLog(Base):
    __tablename__ = "time_logs"

    id = Column(Integer, primary_key=True, index=True)
    user_id = Column(Integer, ForeignKey("users.id"))
    time_in = Column(DateTime, default=datetime.datetime.utcnow)
    time_out = Column(DateTime, nullable=True)

    owner = relationship("User", back_populates="logs")
