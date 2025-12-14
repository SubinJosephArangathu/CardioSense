from flask import Flask, request, jsonify
from flask_cors import CORS
import numpy as np
import pandas as pd
import joblib
import mysql.connector

app = Flask(__name__)
CORS(app)  # Enable CORS for cross-origin requests

# Load model, scaler, and feature order
heart_model = joblib.load("training_report/logistic_regression_model.pkl")
scaler = joblib.load("training_report/scaler.pkl")
feature_order = joblib.load("training_report/feature_order.pkl")

# These must match the features used during training
feature_names = feature_order  # Use the feature order loaded from the training

@app.route('/predict', methods=['POST'])
def predict():
    try:
        data = request.get_json()
        print("📥 Received JSON:", data)

        # Validate required fields
        required_keys = feature_names[:13]  # first 13 features come from frontend
        missing = [key for key in required_keys if key not in data]
        if missing:
            return jsonify({'error': f'Missing fields: {", ".join(missing)}'}), 400

        patient_id = data.get('patient_id', None)

        # Defaults for medical history
        has_hypertension = has_diabetes = has_stroke = respiratory_issues = smoker = 0

        # Fetch patient history from DB if patient_id is provided
        if patient_id:
            try:
                conn = mysql.connector.connect(
                    host="127.0.0.1",
                    user="Tigerbyte",
                    password="HMS@123",
                    database="hms"
                )
                cursor = conn.cursor(dictionary=True)
                cursor.execute("""
                    SELECT has_hypertension, has_diabetes, has_stroke, respiratory_issues, smoker
                    FROM patient_history
                    WHERE patient_id = %s
                    ORDER BY record_date DESC LIMIT 1
                """, (patient_id,))
                history = cursor.fetchone()
                if history:
                    has_hypertension = int(history.get('has_hypertension', 0))
                    has_diabetes = int(history.get('has_diabetes', 0))
                    has_stroke = int(history.get('has_stroke', 0))
                    respiratory_issues = int(history.get('respiratory_issues', 0))
                    smoker = int(history.get('smoker', 0))
                else:
                    has_hypertension = 0
                    has_diabetes = 0
                    has_stroke = 0
                    respiratory_issues = 0
                    smoker = 0
            except Exception as db_error:
                print("❌ History Fetch Error:", db_error)
            finally:
                cursor.close()
                conn.close()

        # Input features in correct order
        features = [
            float(data['age']), float(data['sex']), float(data['cp']),
            float(data['trestbps']), float(data['chol']), float(data['fbs']),
            float(data['restecg']), float(data['thalach']), float(data['exang']),
            float(data['oldpeak']), float(data['slope']), float(data['ca']), float(data['thal']),
            has_diabetes, has_hypertension, has_stroke, smoker, respiratory_issues
        ]

        # Convert features to DataFrame and scale
        features_df = pd.DataFrame([features], columns=feature_names)
        features_scaled = scaler.transform(features_df)
        prob = heart_model.predict_proba(features_scaled)[0][1]

        # Prediction logic
        if prob >= 0.6:
            prediction = "Heart Disease Detected"
            diet_suggestion = "Eat more fruits, vegetables, whole grains. Avoid fried, salty, and sugary foods. Consult a cardiologist."
        elif prob >= 0.5:
            prediction = "You may be at risk. Please consult a doctor."
            diet_suggestion = "Moderate your intake of saturated fats and cholesterol. Include oats, lentils, and green vegetables."
        else:
            prediction = "No Heart Disease"
            diet_suggestion = "Maintain a balanced diet rich in fruits, lean proteins, and whole grains. Stay active."

        # Log prediction to database
        try:
            conn = mysql.connector.connect(
                host="127.0.0.1",
                user="Tigerbyte",
                password="HMS@123",
                database="hms"
            )
            cursor = conn.cursor()
            # Only insert the basic patient inputs to DB — not history
            cursor.execute("""
    INSERT INTO prediction_logs (
        age, sex, cp, trestbps, chol, fbs, restecg, thalach, exang,
        oldpeak, slope, ca, thal,
        heart_result, heart_probability, diet_suggestion
    )
    VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)
""", (
    *features[:13],
    prediction,
    round(float(prob), 2),
    diet_suggestion
))

            conn.commit()
            print("✅ Prediction logged to DB")
        except Exception as db_error:
            print("❌ DB Insert Error:", db_error)
        finally:
            cursor.close()
            conn.close()

        return jsonify({
            'prediction': prediction,
            'probability': round(prob, 2),
            'diet': diet_suggestion
        })

    except Exception as e:
        print("❌ General Error:", e)
        return jsonify({'error': str(e)}), 400


if __name__ == '__main__':
    app.run(debug=True)
