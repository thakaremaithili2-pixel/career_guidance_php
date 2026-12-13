"""
app.py
-------
Flask API that loads the trained model and serves career predictions
to the PHP backend over HTTP.

Run: python app.py
Listens on: http://127.0.0.1:5000/predict
"""

from flask import Flask, request, jsonify
import joblib
import os
import numpy as np

app = Flask(__name__)

MODEL_PATH = "model.pkl"
FEATURES = ["python", "java", "sql", "web_development", "mathematics", "communication", "problem_solving"]

if not os.path.exists(MODEL_PATH):
    raise FileNotFoundError(
        "model.pkl not found. Run 'python generate_dataset.py' then "
        "'python train_model.py' first to create it."
    )

model = joblib.load(MODEL_PATH)


@app.route("/", methods=["GET"])
def home():
    return jsonify({"status": "ok", "message": "Career Guidance AI API is running."})


@app.route("/predict", methods=["POST"])
def predict():
    data = request.get_json(force=True, silent=True)

    if not data:
        return jsonify({"error": "No JSON body received."}), 400

    missing = [f for f in FEATURES if f not in data]
    if missing:
        return jsonify({"error": f"Missing fields: {', '.join(missing)}"}), 400

    try:
        features = [[int(data[f]) for f in FEATURES]]
    except (ValueError, TypeError):
        return jsonify({"error": "All skill fields must be numeric (0-5)."}), 400

    prediction = model.predict(features)[0]
    probabilities = model.predict_proba(features)[0]
    confidence = float(np.max(probabilities) * 100)

    # Also return top-3 careers for potential richer UI later
    classes = model.classes_
    top_idx = np.argsort(probabilities)[::-1][:3]
    top3 = [
        {"career": classes[i], "confidence": round(float(probabilities[i] * 100), 2)}
        for i in top_idx
    ]

    return jsonify({
        "career": prediction,
        "confidence": round(confidence, 2),
        "top3": top3
    })


if __name__ == "__main__":
    app.run(host="127.0.0.1", port=5000, debug=True)
