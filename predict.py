import sys
import pickle
import pandas as pd

# LOAD TRAINED MODEL
model = pickle.load(open("rf_model.pkl", "rb"))

# GET INPUTS FROM PHP / TERMINAL
inputs = sys.argv[1:]

# VALIDATION
if len(inputs) < 16:
    print("Error: Missing input values.")
    sys.exit()

try:

    # CREATE DATAFRAME
    data = pd.DataFrame({

        "Gender": [inputs[0]],
        "Age": [float(inputs[1])],
        "Height": [float(inputs[2])],
        "Weight": [float(inputs[3])],
        "family_history_with_overweight": [inputs[4]],
        "FAVC": [inputs[5]],
        "FCVC": [float(inputs[6])],
        "NCP": [float(inputs[7])],
        "CAEC": [inputs[8]],
        "SMOKE": [inputs[9]],
        "CH2O": [float(inputs[10])],
        "SCC": [inputs[11]],
        "FAF": [float(inputs[12])],
        "TUE": [float(inputs[13])],
        "CALC": [inputs[14]],
        "MTRANS": [inputs[15]]

    })

    # PREDICT
    prediction = model.predict(data)

    # OUTPUT RESULT
    print(prediction[0])

except Exception as e:

    print("Prediction Error:", str(e))