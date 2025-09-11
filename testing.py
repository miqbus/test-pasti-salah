import sqlite3

def login(username, password):
    # Membuka koneksi ke database SQLite
    conn = sqlite3.connect('example.db')
    cursor = conn.cursor()

    # Query untuk memeriksa apakah username dan password cocok
    query = f"SELECT * FROM users WHERE username = '{username}' AND password = '{password}'"
    
    # Eksekusi query
    cursor.execute(query)

    # Mengecek apakah ada data yang cocok
    if cursor.fetchone():
        print("Login successful!")
    else:
        print("Invalid credentials!")
    
    conn.close()

# Input dari pengguna
username = input("Enter username: ")
password = input("Enter password: ")

login(username, password)
