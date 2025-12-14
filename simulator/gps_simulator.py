import socket
import time
import random

sock = socket.socket(socket.AF_INET, socket.SOCK_DGRAM)

SERVER_IP = "127.0.0.1"
SERVER_PORT = 5055

while True:
    lat = 23.8103 + random.uniform(-0.001, 0.001)
    lng = 90.4125 + random.uniform(-0.001, 0.001)
    speed = random.randint(20, 60)

    data = f"IMEI123,{lat},{lng},{speed}"
    sock.sendto(data.encode(), (SERVER_IP, SERVER_PORT))

    print("Sent:", data)
    time.sleep(2)
