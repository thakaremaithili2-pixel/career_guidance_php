"""
generate_dataset.py
--------------------
Generates a synthetic but reasonably realistic labeled dataset for training
the career-recommendation model. Each career has a "skill profile" (the
skills a person in that career typically scores highly on); we sample
around that profile with noise to create many training examples.

For a real final-year submission, ideally replace/augment this with a
dataset collected from real survey responses. This script exists so you
have something bigger and more defensible than a 4-row toy example.

Run: python generate_dataset.py
Produces: dataset.csv
"""

import random
import csv

random.seed(42)

# Skill order: python, java, sql, web_development, mathematics, communication, problem_solving
CAREER_PROFILES = {
    "Data Analyst":          [4, 1, 5, 2, 4, 4, 3],
    "Data Scientist":        [5, 1, 4, 1, 5, 3, 5],
    "Web Developer":         [2, 2, 3, 5, 2, 3, 3],
    "Software Developer":    [3, 5, 3, 3, 3, 2, 5],
    "Database Administrator":[2, 2, 5, 1, 3, 2, 4],
    "UI/UX Designer":        [1, 1, 1, 4, 2, 5, 3],
    "Business Analyst":      [2, 1, 4, 1, 4, 5, 3],
    "AI/ML Engineer":        [5, 2, 3, 1, 5, 2, 5],
}

FEATURES = ["python", "java", "sql", "web_development", "mathematics", "communication", "problem_solving"]

def sample_row(profile, noise=1.2):
    row = []
    for val in profile:
        noisy = val + random.gauss(0, noise)
        noisy = max(0, min(5, round(noisy)))
        row.append(noisy)
    return row

def main():
    rows = []
    samples_per_career = 120  # 8 careers * 120 = 960 rows

    for career, profile in CAREER_PROFILES.items():
        for _ in range(samples_per_career):
            features = sample_row(profile)
            rows.append(features + [career])

    random.shuffle(rows)

    with open("dataset.csv", "w", newline="") as f:
        writer = csv.writer(f)
        writer.writerow(FEATURES + ["career"])
        writer.writerows(rows)

    print(f"Generated dataset.csv with {len(rows)} rows across {len(CAREER_PROFILES)} careers.")

if __name__ == "__main__":
    main()
