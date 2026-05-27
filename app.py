from flask import Flask, request, jsonify
from flask_cors import CORS
import pyodbc

app = Flask(__name__)
CORS(app)

def get_connection():
    conn = pyodbc.connect(
        'DRIVER={SQL Server};'
        "SERVER=SHAHEENHPLT\\SQLEXPRESS;"
        "DATABASE=NAHSL2526;"
        "Trusted_Connection=yes;"
    )
    return conn

# CREATE
@app.route('/students', methods=['POST'])
def create_student():
    data = request.json

    conn = get_connection()
    cursor = conn.cursor()

    cursor.execute(
        "INSERT INTO Students (Name, Age, City) VALUES (?, ?, ?)",
        data['name'],
        data['age'],
        data['city']
    )

    conn.commit()
    conn.close()

    return jsonify({"message": "Student added successfully"})


# READ ALL
@app.route('/students', methods=['GET'])
def get_students():
    conn = get_connection()
    cursor = conn.cursor()

    cursor.execute("SELECT ID, Name, Age, City FROM Students")
    rows = cursor.fetchall()

    students = []

    for row in rows:
        students.append({
            "id": row.ID,
            "name": row.Name,
            "age": row.Age,
            "city": row.City
        })

    conn.close()
    return jsonify(students)


# READ ONE
@app.route('/students/<int:id>', methods=['GET'])
def get_student(id):
    conn = get_connection()
    cursor = conn.cursor()

    cursor.execute(
        "SELECT ID, Name, Age, City FROM Students WHERE ID=?",
        id
    )

    row = cursor.fetchone()

    conn.close()

    if row:
        return jsonify({
            "id": row.ID,
            "name": row.Name,
            "age": row.Age,
            "city": row.City
        })

    return jsonify({"message": "Student not found"}), 404


# UPDATE
@app.route('/students/<int:id>', methods=['PUT'])
def update_student(id):
    data = request.json

    conn = get_connection()
    cursor = conn.cursor()

    cursor.execute(
        """
        UPDATE Students
        SET Name=?, Age=?, City=?
        WHERE ID=?
        """,
        data['name'],
        data['age'],
        data['city'],
        id
    )

    conn.commit()
    conn.close()

    return jsonify({"message": "Student updated successfully"})


# DELETE
@app.route('/students/<int:id>', methods=['DELETE'])
def delete_student(id):
    conn = get_connection()
    cursor = conn.cursor()

    cursor.execute("DELETE FROM Students WHERE ID=?", id)

    conn.commit()
    conn.close()

    return jsonify({"message": "Student deleted successfully"})


if __name__ == '__main__':
    app.run(port=5000, debug=True)