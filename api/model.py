from pydantic import BaseModel, Field

class Aluno(BaseModel):
    numero_presenca: int = Field(ge=0, le=365)
    numero_faltas: int = Field(ge=0, le=365)
    media_nota_todas_disciplinas: float = Field(ge=0, le=10)
    media_dias_atraso_mensalidades: int = Field(ge=0, le=365)
    media_acessos_mensais_plataforma_ead: int = Field(ge=0, le=1000*30)
