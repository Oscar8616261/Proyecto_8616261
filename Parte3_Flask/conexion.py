import mysql.connector

def conectar():
    return mysql.connector.connect(
        host="127.0.0.1",
        user="root",          # tu usuario MySQL
        password="root",          # tu contraseña MySQL
        database="db_proy_8616261"  # tu base de datos Laravel
    )
