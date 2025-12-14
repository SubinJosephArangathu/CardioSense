# ✅ UPDATED: training_with_history.py

import os
import pandas as pd
import numpy as np
import matplotlib.pyplot as plt
import seaborn as sns
from sklearn.metrics import classification_report, confusion_matrix, accuracy_score
from sklearn.model_selection import train_test_split
from sklearn.preprocessing import StandardScaler
from sklearn.linear_model import LogisticRegression
from sklearn.tree import DecisionTreeClassifier
from sklearn.ensemble import RandomForestClassifier
from sklearn.svm import SVC
from sklearn.neighbors import KNeighborsClassifier
from reportlab.lib.pagesizes import letter
from reportlab.pdfgen import canvas
import joblib

# Create output directory
output_dir = "training_report"
os.makedirs(output_dir, exist_ok=True)

# Load updated dataset with medical history features
data = pd.read_csv("heart_disease_data_with_history.csv")

# Features & target
X = data.drop("condition", axis=1)
y = data["condition"]

# Save the feature columns used — important for inference
feature_order = X.columns.tolist()
joblib.dump(feature_order, f"{output_dir}/feature_order.pkl")

# Split and scale
X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.2, stratify=y, random_state=42
)
scaler = StandardScaler()
X_train_scaled = scaler.fit_transform(X_train)
X_test_scaled = scaler.transform(X_test)

# Define ML models
models = {
    "Logistic Regression": LogisticRegression(max_iter=1000),
    "Decision Tree": DecisionTreeClassifier(criterion="entropy", max_depth=6, random_state=42),
    "Random Forest": RandomForestClassifier(n_estimators=150, max_depth=10, random_state=42),
    "SVM": SVC(probability=True),
    "KNN": KNeighborsClassifier(n_neighbors=7)
}

# Train, evaluate, save
results = []
model_outputs = {}

for name, model in models.items():
    model.fit(X_train_scaled, y_train)
    y_pred = model.predict(X_test_scaled)

    acc = accuracy_score(y_test, y_pred)
    report = classification_report(y_test, y_pred, output_dict=True, target_names=["No Disease", "Disease"])
    cm = confusion_matrix(y_test, y_pred)

    results.append({
        "Model": name,
        "Accuracy": acc,
        "Precision": report["Disease"]["precision"],
        "Recall": report["Disease"]["recall"],
        "F1": report["Disease"]["f1-score"]
    })

    model_outputs[name] = cm
    model_filename = f"{output_dir}/{name.lower().replace(' ', '_')}_model.pkl"
    joblib.dump(model, model_filename)

    # Save the Logistic Regression model and scaler for Flask app
    if name == "Logistic Regression":
        joblib.dump(model, "logistic_regression_model.pkl")
        joblib.dump(scaler, "scaler.pkl")

# Save scaler again (backup inside report folder)
joblib.dump(scaler, f"{output_dir}/scaler.pkl")

# Plot accuracies
df_results = pd.DataFrame(results)
plt.figure(figsize=(10, 6))
sns.barplot(x="Accuracy", y="Model", data=df_results)
plt.title("Model Accuracy with Medical History")
plt.tight_layout()
plt.savefig(f"{output_dir}/accuracy_comparison.png")
plt.close()

# Save confusion matrices
for name, cm in model_outputs.items():
    plt.figure(figsize=(5, 4))
    sns.heatmap(cm, annot=True, fmt="d", cmap="Blues", xticklabels=["No Disease", "Disease"], yticklabels=["No Disease", "Disease"])
    plt.title(f"{name} - Confusion Matrix")
    plt.savefig(f"{output_dir}/{name}_cm.png")
    plt.close()

# Create summary PDF
pdf = canvas.Canvas(f"{output_dir}/evaluation_report.pdf", pagesize=letter)
pdf.setFont("Helvetica-Bold", 16)
pdf.drawString(50, 750, "Heart Disease Prediction Model Evaluation")
pdf.setFont("Helvetica", 12)
y = 720
for result in results:
    line = f"{result['Model']}: Accuracy={result['Accuracy']:.2f}, Precision={result['Precision']:.2f}, Recall={result['Recall']:.2f}, F1={result['F1']:.2f}"
    pdf.drawString(50, y, line)
    y -= 20
pdf.showPage()
pdf.drawImage(f"{output_dir}/accuracy_comparison.png", 50, 400, width=500, preserveAspectRatio=True)
pdf.save()

print("✅ Training completed. Models and report saved.")
