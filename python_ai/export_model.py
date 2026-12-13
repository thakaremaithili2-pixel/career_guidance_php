"""
export_model.py
----------------
Converts the trained RandomForest (model.pkl) into a plain JSON file
(model.json) so predictions can be served WITHOUT scikit-learn/numpy/pandas.

Why: on PCs with Windows Smart App Control / AppLocker, sklearn's compiled
files are blocked. A JSON model + pure-Python predictor has nothing to block.

Run this wherever sklearn works (Colab, WSL, another PC):
    python export_model.py
Or just run train_model.py, which calls export_model automatically.
"""
import json


def export_forest(model, features, path="model.json"):
    trees = []
    for est in model.estimators_:
        t = est.tree_
        leaf_probs = {}
        for i in range(t.node_count):
            if t.children_left[i] == -1:          # leaf node
                v = t.value[i][0]
                total = float(v.sum())
                leaf_probs[str(i)] = [float(x) / total for x in v]
        trees.append({
            "left": t.children_left.tolist(),
            "right": t.children_right.tolist(),
            "feature": t.feature.tolist(),
            "threshold": t.threshold.tolist(),
            "leaf": leaf_probs,
        })
    data = {
        "features": list(features),
        "classes": [str(c) for c in model.classes_],
        "trees": trees,
    }
    with open(path, "w") as f:
        json.dump(data, f, separators=(",", ":"))
    print(f"Exported {len(trees)} trees to {path}")


if __name__ == "__main__":
    import joblib
    FEATURES = ["python", "java", "sql", "web_development", "mathematics", "communication", "problem_solving"]
    export_forest(joblib.load("model.pkl"), FEATURES)
