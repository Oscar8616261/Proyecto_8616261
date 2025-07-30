from flask import Flask, render_template
from conexion import conectar

app = Flask(__name__)

@app.route('/')
def index():
    return '''<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 40px;">
    <div style="max-width: 500px; margin: auto; background-color: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <h2 style="text-align: center; color: #2c3e50;">📊 Bienvenido a los Reportes</h2>
        <ul style="list-style: none; padding: 0;">
            <li style="margin: 15px 0;">
                <a href="/ventas" style="display: block; background-color: #3498db; color: white; padding: 12px; border-radius: 6px; text-align: center; text-decoration: none;">🛒 Reporte de Ventas</a>
            </li>
            <li style="margin: 15px 0;">
                <a href="/clientes" style="display: block; background-color: #2ecc71; color: white; padding: 12px; border-radius: 6px; text-align: center; text-decoration: none;">👥 Reporte de Clientes</a>
            </li>
            <li style="margin: 15px 0;">
                <a href="/productos" style="display: block; background-color: #e67e22; color: white; padding: 12px; border-radius: 6px; text-align: center; text-decoration: none;">📦 Reporte de Productos</a>
            </li>
        </ul>
    </div>
</body>
</html>'''

@app.route('/ventas')
def ventas():
    db = conectar()
    cursor = db.cursor(dictionary=True)
    cursor.execute("""
        SELECT v.id, v.nombre_cliente, v.monto_total, v.created_at, u.name as usuario
        FROM ventas v
        JOIN users u ON v.user_id = u.id
    """)
    ventas = cursor.fetchall()
    return render_template('ventas.html', ventas=ventas)

@app.route('/clientes')
def clientes():
    db = conectar()
    cursor = db.cursor(dictionary=True)
    cursor.execute("""
        SELECT DISTINCT nombre_cliente, created_at FROM ventas
    """)
    clientes = cursor.fetchall()
    return render_template('clientes.html', clientes=clientes)

@app.route('/productos')
def productos():
    db = conectar()
    cursor = db.cursor(dictionary=True)
    cursor.execute("SELECT id, nombre, precio, cantidad, descripcion, estado FROM productos")
    productos = cursor.fetchall()
    return render_template('productos.html', productos=productos)

if __name__ == '__main__':
    app.run(debug=True)
