# api.py - DENGAN FITUR HALAMAN DETAIL DUMMY
from flask import Flask, request, jsonify
from flask_cors import CORS
import pandas as pd
from rapidfuzz import fuzz
import json

app = Flask(__name__)
CORS(app)

# Load dataset
JSON_FILE_PATH = "dataset_failure_master_clean.json"

def load_dataset():
    """Load dataset"""
    try:
        with open(JSON_FILE_PATH, 'r', encoding='utf-8') as f:
            data_list = json.load(f)
        
        df = pd.DataFrame(data_list)
        
        # Normalisasi
        df["kategori_area_norm"] = df["Kategori Area"].astype(str).str.lower().str.strip()
        df["mesin_norm"] = df["Jenis Mesin"].astype(str).str.lower().str.strip()
        df["failure_norm"] = df["Jenis Failure"].astype(str).str.lower().str.strip()
        df["search_norm"] = df["Search String"].astype(str).str.lower().str.strip()
        
        df["Frekuensi"] = pd.to_numeric(df["Frekuensi"], errors='coerce').fillna(0)
        
        print(f"Dataset loaded: {len(df)} records")
        print(f"Kategori Area unik: {df['Kategori Area'].unique()[:10]}")  # Debug
        return df
        
    except Exception as e:
        print(f"Error loading dataset: {e}")
        return pd.DataFrame()
    
# Load data
df = load_dataset()

def smart_search_filtered(kategori_area, jenis_mesin, jenis_failure, query):
    """Smart search dengan filter"""
    if df.empty:
        return pd.DataFrame()
    
    # Filter data
    df_f = df[
        (df["kategori_area_norm"] == kategori_area.lower().strip()) &
        (df["mesin_norm"] == jenis_mesin.lower().strip()) &
        (df["failure_norm"] == jenis_failure.lower().strip())
    ].copy()

    if df_f.empty:
        return pd.DataFrame()

    q = query.lower().strip()

    # Hitung fuzzy score
    df_f["fuzzy_score"] = df_f["search_norm"].apply(
        lambda x: fuzz.partial_ratio(q, x)
    )
    
    # Ranking
    df_f["rank_score"] = (
        df_f["fuzzy_score"] * 0.7 +
        df_f["Frekuensi"].astype(float) * 0.3
    )

    # Sort dan return
    result = df_f.sort_values("rank_score", ascending=False)[[
        "ID",
        "Kategori Area",
        "Jenis Mesin",
        "Jenis Failure",
        "Search String",
        "Frekuensi",
        "fuzzy_score",
        "rank_score"
    ]]
    
    return result

def get_suggestions(kategori_area, jenis_mesin, jenis_failure, query, limit=5):
    """Get autocomplete suggestions"""
    if df.empty or not query:
        return []
    
    results = smart_search_filtered(kategori_area, jenis_mesin, jenis_failure, query)
    
    if not results.empty:
        # Return dengan ID dan Search String
        suggestions = []
        for _, row in results.head(limit).iterrows():
            suggestions.append({
                "id": int(row["ID"]),
                "text": row["Search String"]
            })
        return suggestions
    
    return []

# ====== ENDPOINTS ======
@app.route('/')
def index():
    return jsonify({"status": "ok"})

@app.route('/api/filters', methods=['GET'])
def get_filters():
    """Get filter options"""
    if df.empty:
        return jsonify({"error": "Dataset tidak tersedia"}), 500
    
    areas_original = sorted(df["Kategori Area"].dropna().unique().tolist())
    
    return jsonify({
        "status": "success",
        "areas": areas_original
    })

@app.route('/api/filter-options', methods=['GET'])
def get_filter_options():
    """Get cascading filter options"""
    area = request.args.get('area', '')
    mesin = request.args.get('mesin', '')
    
    response = {}
    
    # Areas
    areas_original = sorted(df["Kategori Area"].dropna().unique().tolist())
    response['areas'] = areas_original
    
    # Mesins based on area
    if area:
        area_normalized = area.lower().strip()
        area_mask = df["kategori_area_norm"] == area_normalized
        
        if area_mask.any():
            area_df = df[area_mask]
            mesins_unique = sorted(area_df["Jenis Mesin"].dropna().unique().tolist())
            response['mesins'] = mesins_unique
        else:
            response['mesins'] = []
    else:
        mesins_unique = sorted(df["Jenis Mesin"].dropna().unique().tolist())
        response['mesins'] = mesins_unique
    
    # Failures based on mesin
    if mesin:
        mesin_normalized = mesin.lower().strip()
        mesin_mask = df["mesin_norm"] == mesin_normalized
        
        if mesin_mask.any():
            mesin_df = df[mesin_mask]
            failures_unique = sorted(mesin_df["Jenis Failure"].dropna().unique().tolist())
            response['failures'] = failures_unique
        else:
            response['failures'] = []
    elif area:
        area_normalized = area.lower().strip()
        area_mask = df["kategori_area_norm"] == area_normalized
        
        if area_mask.any():
            area_df = df[area_mask]
            failures_unique = sorted(area_df["Jenis Failure"].dropna().unique().tolist())
            response['failures'] = failures_unique
        else:
            response['failures'] = []
    else:
        failures_unique = sorted(df["Jenis Failure"].dropna().unique().tolist())
        response['failures'] = failures_unique
    
    return jsonify({
        "status": "success",
        "data": response
    })

@app.route('/api/search', methods=['POST'])
def search():
    """Main search endpoint"""
    try:
        data = request.json
        
        if not all(k in data for k in ['area', 'mesin', 'failure', 'query']):
            return jsonify({"error": "Missing required fields"}), 400
        
        result = smart_search_filtered(
            data['area'],
            data['mesin'],
            data['failure'],
            data['query']
        )
        
        if not result.empty:
            results_list = result.to_dict('records')
            return jsonify({
                "status": "success",
                "count": len(results_list),
                "results": results_list
            })
        else:
            return jsonify({
                "status": "success",
                "count": 0,
                "results": []
            })
            
    except Exception as e:
        return jsonify({"status": "error", "message": str(e)}), 500

@app.route('/api/suggestions', methods=['GET'])
def suggestions():
    """Autocomplete suggestions endpoint"""
    area = request.args.get('area', '')
    mesin = request.args.get('mesin', '')
    failure = request.args.get('failure', '')
    query = request.args.get('q', '')
    
    if not query:
        return jsonify({"suggestions": []})
    
    if not all([area, mesin, failure]):
        return jsonify({"suggestions": []})
    
    suggestions_list = get_suggestions(area, mesin, failure, query, limit=5)
    
    return jsonify({
        "status": "success",
        "suggestions": suggestions_list
    })

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000)