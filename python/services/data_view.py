from services.dataset_store import get_df
from services.uuid_store import load_used_uuids

def effective_df(cfg: dict):
    """
    Uploaded DF minus rows whose uuid already exists in data/uuid.csv
    """
    df = get_df()
    uuid_col = cfg.get("dataset", {}).get("uuid_col", "uuid")

    used = load_used_uuids(uuid_col)
    if used and uuid_col in df.columns:
        s = df[uuid_col].astype(str).str.strip()
        df = df[~s.isin(used)]

    return df