# check_duplicates.py
import pandas as pd
import json

def check_mesin_duplicates():
    """Check and fix mesin duplicates"""
    
    with open('dataset_failure_master_clean.json', 'r', encoding='utf-8') as f:
        data_list = json.load(f)
    
    df = pd.DataFrame(data_list)
    
    print("=" * 60)
    print("CHECKING MESIN DUPLICATES")
    print("=" * 60)
    
    # Per area
    for area in df['Kategori Area'].unique():
        if pd.isna(area):
            continue
            
        area_df = df[df['Kategori Area'] == area]
        mesins = area_df['Jenis Mesin'].unique()
        
        print(f"\nArea: {area}")
        print(f"Total mesin (raw): {len(mesins)}")
        
        # Check for duplicates with normalization
        normalized_mesins = {}
        duplicates = []
        
        for mesin in mesins:
            if pd.isna(mesin):
                continue
                
            normalized = str(mesin).lower().strip()
            normalized = ' '.join(normalized.split())  # Remove multiple spaces
            
            if normalized in normalized_mesins:
                duplicates.append((normalized_mesins[normalized], mesin))
            else:
                normalized_mesins[normalized] = mesin
        
        print(f"Total mesin (normalized): {len(normalized_mesins)}")
        
        if duplicates:
            print("Duplikat ditemukan:")
            for original, duplicate in duplicates:
                print(f"  '{original}' == '{duplicate}'")
                
                # Tampilkan contoh data
                original_data = df[df['Jenis Mesin'] == original].head(1)
                duplicate_data = df[df['Jenis Mesin'] == duplicate].head(1)
                
                if not original_data.empty:
                    print(f"    Original: {original_data['Search String'].iloc[0][:50]}...")
                if not duplicate_data.empty:
                    print(f"    Duplicate: {duplicate_data['Search String'].iloc[0][:50]}...")
        
        # Tampilkan semua mesin di area ini
        print("\nSemua mesin di area ini:")
        for i, mesin in enumerate(sorted(mesins), 1):
            if pd.isna(mesin):
                continue
            count = len(area_df[area_df['Jenis Mesin'] == mesin])
            print(f"  {i:2d}. {mesin:30s} ({count} records)")

if __name__ == "__main__":
    check_mesin_duplicates()