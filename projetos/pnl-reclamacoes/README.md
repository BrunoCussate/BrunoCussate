# Classificação de reclamações de clientes (PLN)

Roteia reclamações em 5 categorias usando TF-IDF e Regressão Logística, comparando unigramas com bigramas.

**Tecnologias:** Python, pandas, NumPy, scikit-learn, Matplotlib e Seaborn.

## Resultados na validação (695 reclamações)

| Modelo | Acurácia | F1-macro |
|---|---|---|
| Classe majoritária (baseline) | 24,17% | 7,79% |
| TF-IDF + Regressão Logística | 92,95% | 92,88% |

## Como executar
Mantenha o CSV na mesma pasta do notebook e execute todas as células.
