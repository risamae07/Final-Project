import pandas as pd
import pickle

from sklearn.model_selection import train_test_split
from sklearn.ensemble import RandomForestClassifier
from sklearn.compose import ColumnTransformer
from sklearn.preprocessing import OneHotEncoder
from sklearn.pipeline import Pipeline
from sklearn.metrics import accuracy_score

print("Loading dataset...")

df = pd.read_csv("obesity.csv")
df.columns = df.columns.str.strip()

# Remove ID column if exists
if "id" in df.columns:
    df = df.drop("id", axis=1)

target = "NObeyesdad"

X = df.drop(target, axis=1)
y = df[target]

# Separate categorical & numeric
categorical_cols = X.select_dtypes(include=["object"]).columns
numeric_cols = X.select_dtypes(exclude=["object"]).columns

# Preprocessing
preprocessor = ColumnTransformer(
    transformers=[
        ("cat", OneHotEncoder(handle_unknown="ignore"), categorical_cols),
        ("num", "passthrough", numeric_cols)
    ]
)

# Model pipeline
model = Pipeline([
    ("preprocessor", preprocessor),
    ("classifier", RandomForestClassifier(n_estimators=100, random_state=42))
])

# Train/test split
X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.2, random_state=42
)

print("Training model...")
model.fit(X_train, y_train)

# Accuracy
pred = model.predict(X_test)
acc = accuracy_score(y_test, pred)

# Save model
with open("rf_model.pkl", "wb") as f:
    pickle.dump(model, f)

print("DONE ✅")
print("Accuracy:", round(acc * 100, 2), "%")