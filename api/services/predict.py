import joblib
import numpy as np

class PredictService:

    def __init__(self, model_path: str):
        self.model = joblib.load(model_path)

    def predict(self, aluno):
        dados = np.array([[
            aluno.numero_presenca,
            aluno.numero_faltas,
            aluno.media_nota_todas_disciplinas,
            aluno.media_dias_atraso_mensalidades,
            aluno.media_acessos_mensais_plataforma_ead
        ]])

        pred = self.model.predict(dados)[0]

        proba = self.model.predict_proba(dados)[0]

        prob_normal = float(proba[0])
        prob_risco = float(proba[1])

        return {
            "risco": int(pred),
            "probabilidades": {
                "normal": round(prob_normal, 4),
                "risco": round(prob_risco, 4)
            }
        }
