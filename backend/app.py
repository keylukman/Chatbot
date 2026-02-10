from flask import Flask, request, jsonify
from flask_cors import CORS
import os, json, re, random, logging
from difflib import SequenceMatcher
from datetime import datetime
import pytz

# ======================
# Flask Init
# ======================
app = Flask(__name__)
CORS(app)
logging.basicConfig(level=logging.INFO)

# ======================
# WhatsApp UTI
# ======================
WA_NUMBER = "6285281023064"
WA_LINK = f"https://wa.me/{WA_NUMBER}"

# ======================
# Optional TF-IDF
# ======================
try:
    from sklearn.feature_extraction.text import TfidfVectorizer
    from sklearn.metrics.pairwise import cosine_similarity
    SKLEARN_AVAILABLE = True
except Exception:
    SKLEARN_AVAILABLE = False

# ======================
# Load Database FAQ
# ======================
BASE_DIR = os.path.dirname(__file__)
DB_PATH = os.path.join(BASE_DIR, 'database_faq.json')

questions = []
answers = []
qa_pairs = []

if os.path.exists(DB_PATH):
    try:
        with open(DB_PATH, 'r', encoding='utf-8') as f:
            data = json.load(f)

        for cat, qdict in data.items():
            if isinstance(qdict, dict):
                for q, a in qdict.items():
                    questions.append(q.strip())
                    answers.append(a)
                    qa_pairs.append((q.strip(), a))

        app.logger.info("FAQ loaded: %d questions", len(questions))
    except Exception:
        app.logger.exception("Gagal load database_faq.json")

# ======================
# TF-IDF Build
# ======================
vectorizer = None
tfidf_matrix = None

if SKLEARN_AVAILABLE and questions:
    try:
        vectorizer = TfidfVectorizer(stop_words="english")
        tfidf_matrix = vectorizer.fit_transform(questions)
    except Exception:
        app.logger.exception("TF-IDF gagal dibuat")

# ======================
# Helpers
# ======================
def normalize(text):
    text = text.lower()
    text = re.sub(r"[^a-z0-9\s]+", " ", text)
    text = re.sub(r"\s+", " ", text).strip()
    return text

def is_cs_working_time():
    tz = pytz.timezone("Asia/Jakarta")
    now = datetime.now(tz)
    return 8 <= now.hour < 16

# ======================
# Database Response
# ======================
def get_db_response(user_message):
    msg = user_message.lower()

    if any(g in msg for g in ("halo", "hallo", "hi", "hello")):
        return "Halo 😊 Ada yang bisa kami bantu?"

    # --- TF-IDF ---
    if SKLEARN_AVAILABLE and vectorizer and tfidf_matrix is not None:
        try:
            u_vec = vectorizer.transform([user_message])
            sims = cosine_similarity(u_vec, tfidf_matrix)[0]
            idx = int(sims.argmax())
            if sims[idx] >= 0.35:
                return answers[idx]
        except Exception:
            pass

    # --- Fallback ---
    user_norm = normalize(user_message)
    best_score = 0
    best_answer = None

    for q, a in qa_pairs:
        q_norm = normalize(q)
        seq = SequenceMatcher(None, user_norm, q_norm).ratio()
        overlap = len(set(user_norm.split()) & set(q_norm.split())) / max(1, len(q_norm.split()))
        score = max(seq, overlap)

        if score > best_score:
            best_score = score
            best_answer = a

    if best_score >= 0.45:
        return best_answer

    return None

# ======================
# CS RAMAH + WA
# ======================
def get_ai_response(user_message):
    msg = user_message.lower()

    # --- WhatsApp / Nomor UTI ---
    if any(k in msg for k in ("nomor uti", "nomor wa", "whatsapp", "hubungi", "kontak")):
        return (
            "Baik, terima kasih sudah menghubungi kami 😊<br><br>"
            "📱 <b>Kontak WhatsApp Resmi UTI:</b><br>"
            f"<a href='{WA_LINK}' target='_blank'>+62 852-8102-3064</a><br><br>"
            "Silakan klik nomor di atas untuk langsung terhubung ke WhatsApp kami."
        )

    # --- Di luar jam kerja ---
    if not is_cs_working_time():
        return (
            "Terima kasih sudah menghubungi kami 🙏<br><br>"
            "Saat ini layanan Customer Service sedang di luar jam operasional.<br><br>"
            "🕗 Jam layanan:<br>"
            "08.00 – 16.00 WIB<br><br>"
            "Silakan tinggalkan pesan, kami akan membantu pada jam kerja berikutnya 😊"
        )

    # --- CS Ramah ---
    openings = [
        "Baik, terima kasih sudah menghubungi kami 😊",
        "Terima kasih atas pertanyaannya 🙏",
        "Dengan senang hati kami bantu 😊",
        "Terima kasih telah menghubungi layanan kami."
    ]

    if "kenapa" in msg:
        return f"{random.choice(openings)} Hal tersebut bisa terjadi karena beberapa faktor. Mohon dijelaskan lebih detail agar kami dapat membantu dengan tepat."

    if "cara" in msg or "bagaimana" in msg:
        return f"{random.choice(openings)} Mohon diinformasikan detailnya agar solusi yang kami berikan sesuai."

    if "error" in msg or "gagal" in msg or "tidak bisa" in msg:
        return f"{random.choice(openings)} Mohon maaf atas kendala yang dialami. Silakan sampaikan detail error yang muncul."

    return f"{random.choice(openings)} Silakan sampaikan pertanyaan atau kendala yang Anda alami 😊"

# ======================
# Route
# ======================
@app.route("/get_response", methods=["POST"])
def chat():
    data = request.get_json() or {}
    user_message = (data.get("message", "") or "").strip()

    if not user_message:
        return jsonify({"reply": "Halo 😊 Silakan tuliskan pertanyaan Anda."})

    # Database prioritas
    db_answer = get_db_response(user_message)
    if db_answer:
        return jsonify({"reply": db_answer})

    # AI 50%
    if random.random() < 0.5:
        return jsonify({"reply": get_ai_response(user_message)})

    return jsonify({"reply": "Mohon maaf, pertanyaan Anda belum dapat kami jawab saat ini 🙏"})

# ======================
# Run
# ======================
if __name__ == "__main__":
    app.run(port=5000, debug=True)
