import pandas as pd

def build_mask(df: pd.DataFrame, rules: list):
    if df is None or df.empty:
        return pd.Series([], dtype=bool)

    mask = pd.Series(True, index=df.index)

    for r in (rules or []):
        col = r.get("col")
        op = r.get("op")
        val = r.get("value")

        if not col or col not in df.columns or not op:
            continue

        s = df[col]

        try:
            if op == "==":
                mask &= (s == val)
            elif op == "!=":
                mask &= (s != val)
            elif op == "in":
                vals = val if isinstance(val, list) else [val]
                mask &= s.isin(vals)
            elif op == "not in":
                vals = val if isinstance(val, list) else [val]
                mask &= ~s.isin(vals)
            elif op == ">":
                mask &= (pd.to_numeric(s, errors="coerce") > float(val))
            elif op == ">=":
                mask &= (pd.to_numeric(s, errors="coerce") >= float(val))
            elif op == "<":
                mask &= (pd.to_numeric(s, errors="coerce") < float(val))
            elif op == "<=":
                mask &= (pd.to_numeric(s, errors="coerce") <= float(val))
        except Exception:
            continue

    return mask.fillna(False)

def apply_filters(df: pd.DataFrame, selected: dict, levels: list):
    out = df
    for lvl in (levels or []):
        vals = selected.get(lvl) or []
        if vals:
            out = out[out[lvl].astype(str).isin([str(x) for x in vals])]
    return out