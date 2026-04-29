from fastapi import FastAPI, Request, HTTPException
from fastapi.responses import JSONResponse
from model import Aluno
from services.predict import PredictService

# rate limit
from slowapi import Limiter
from slowapi.util import get_remote_address
from slowapi.middleware import SlowAPIMiddleware

from dotenv import load_dotenv
import os

load_dotenv()

API_KEY = os.getenv("API_KEY")
MODEL_PATH = os.getenv("MODEL_PATH")

app = FastAPI()

# limiter
limiter = Limiter(key_func=get_remote_address)
app.state.limiter = limiter
app.add_middleware(SlowAPIMiddleware)

ALLOWED_PATHS = ["/docs", "/openapi.json"]

@app.middleware("http")
async def auth(request: Request, call_next):

    if request.url.path in ALLOWED_PATHS:
        return await call_next(request)

    api_key = request.headers.get("x-api-key")

    if api_key != API_KEY:
        return JSONResponse(
            status_code=401,
            content={"detail": "Unauthorized"}
        )

    response = await call_next(request)
    return response

# service
service = PredictService(MODEL_PATH)

# endpoint
@app.post("/predict")
@limiter.limit("5/minute")
def prever(request: Request, aluno: Aluno):

    try:
        resultado = service.predict(aluno)
        return resultado

    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))