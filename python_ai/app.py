"""
app.py  (pure-Python version - NO pip packages needed)
-------------------------------------------------------
Serves career predictions to the PHP backend using only the Python
standard library and model.json (exported from the trained RandomForest).

Works on locked-down Windows PCs where scikit-learn / numpy / pandas /
Flask cannot be loaded (Application Control / Smart App Control).

Run:  python app.py
URL:  http://127.0.0.1:5000/predict   (same API as before)
"""

import json
import os
import webbrowser
from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
MODEL_PATH = os.path.join(BASE_DIR, "model.json")
HOST = "0.0.0.0" if "PORT" in os.environ else "127.0.0.1"
PORT = int(os.environ.get("PORT", 5000))

if not os.path.exists(MODEL_PATH):
    raise FileNotFoundError(
        "model.json not found. Run 'python export_model.py' (needs scikit-learn, "
        "e.g. on Google Colab) or use the model.json that ships with the project."
    )

with open(MODEL_PATH) as f:
    MODEL = json.load(f)

FEATURES = MODEL["features"]
CLASSES = MODEL["classes"]
TREES = MODEL["trees"]
for _t in TREES:                       # JSON keys are strings -> ints
    _t["leaf"] = {int(k): v for k, v in _t["leaf"].items()}


def predict_proba(x):
    """Average the leaf class-probabilities of every tree (same as sklearn)."""
    sums = [0.0] * len(CLASSES)
    for t in TREES:
        left, right, feat, thr = t["left"], t["right"], t["feature"], t["threshold"]
        node = 0
        while left[node] != -1:
            node = left[node] if x[feat[node]] <= thr[node] else right[node]
        for i, p in enumerate(t["leaf"][node]):
            sums[i] += p
    n = len(TREES)
    return [s / n for s in sums]


class Handler(BaseHTTPRequestHandler):
    def _send(self, code, payload):
        body = json.dumps(payload).encode("utf-8")
        self.send_response(code)
        self.send_header("Content-Type", "application/json")
        self.send_header("Content-Length", str(len(body)))
        self.end_headers()
        self.wfile.write(body)

    def do_GET(self):
        if self.path.rstrip("/") == "":
            self._send(200, {"status": "ok", "message": "Career Guidance AI API is running."})
        else:
            self._send(404, {"error": "Not found."})

    def do_POST(self):
        if self.path.rstrip("/") != "/predict":
            return self._send(404, {"error": "Not found."})

        try:
            length = int(self.headers.get("Content-Length", 0))
            data = json.loads(self.rfile.read(length) or b"null")
        except (ValueError, UnicodeDecodeError):
            data = None

        if not isinstance(data, dict) or not data:
            return self._send(400, {"error": "No JSON body received."})

        missing = [f for f in FEATURES if f not in data]
        if missing:
            return self._send(400, {"error": f"Missing fields: {', '.join(missing)}"})

        try:
            x = [int(data[f]) for f in FEATURES]
        except (ValueError, TypeError):
            return self._send(400, {"error": "All skill fields must be numeric (0-5)."})

        probs = predict_proba(x)
        order = sorted(range(len(probs)), key=lambda i: (-probs[i], i))
        best = order[0]
        self._send(200, {
            "career": CLASSES[best],
            "confidence": round(probs[best] * 100, 2),
            "top3": [{"career": CLASSES[i], "confidence": round(probs[i] * 100, 2)} for i in order[:3]],
        })

    def log_message(self, fmt, *args):
        print("%s - %s" % (self.address_string(), fmt % args))


if __name__ == "__main__":
    print(f"Career Guidance AI API running on http://{HOST}:{PORT}  (Ctrl+C to stop)")
    SITE = "http://localhost/career_guidance_php/php/index.php"
    print("Website:", SITE)
    ThreadingHTTPServer((HOST, PORT), Handler).serve_forever()
