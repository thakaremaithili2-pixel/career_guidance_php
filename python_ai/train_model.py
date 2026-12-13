"""
train_model.py
---------------
Trains a RandomForestClassifier on dataset.csv (student skill scores -> career)
and evaluates it with accuracy, precision, recall and F1-score, as recommended
for a proper final-year submission (rather than judging on training data alone).

Run: python train_model.py
Produces: model.pkl
"""

import pandas as pd
from sklearn.ensemble import RandomForestClassifier
from sklearn.model_selection import train_test_split
from sklearn.metrics import accuracy_score, classification_report
import joblib
import os
from export_model import export_forest

FEATURES = ["python", "java", "sql", "web_development", "mathematics", "communication", "problem_solving"]

def main():
    if not os.path.exists("dataset.csv"):
        raise FileNotFoundError(
            "dataset.csv not found. Run 'python generate_dataset.py' first "
            "(or replace it with your own real survey dataset with the same columns)."
        )

    df = pd.read_csv("dataset.csv")

    X = df[FEATURES]
    y = df["career"]

    X_train, X_test, y_train, y_test = train_test_split(
        X, y, test_size=0.2, random_state=42, stratify=y
    )

    model = RandomForestClassifier(
        n_estimators=200,
        max_depth=10,
        random_state=42
    )
    model.fit(X_train, y_train)

    # ---------------- Evaluation ----------------
    y_pred = model.predict(X_test)
    acc = accuracy_score(y_test, y_pred)

    print(f"\nTest Accuracy: {acc * 100:.2f}%\n")
    print("Classification Report:")
    print(classification_report(y_test, y_pred))

    # ---------------- Save model ----------------
    joblib.dump(model, "model.pkl")
    print("Model saved as model.pkl")

    # Also export a JSON copy so app.py can serve it without scikit-learn
    export_forest(model, FEATURES, "model.json")

if __name__ == "__main__":
    main()
