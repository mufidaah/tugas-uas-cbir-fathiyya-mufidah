from flask import Flask, request, jsonify
import cv2
import numpy as np

app = Flask(__name__)


def hitung_warna_dominan(fitur, jumlah=3):
    """Mengubah bin histogram terbesar menjadi warna (kode hex)."""
    terbesar = np.argsort(fitur)[::-1][:jumlah]
    hasil = []

    for nomor in terbesar:
        h = int(nomor // 64)
        s = int((nomor % 64) // 8)
        v = int(nomor % 8)

        piksel = np.uint8([[[int((h + 0.5) * 22.5), s * 32 + 16, v * 32 + 16]]])
        b, g, r = cv2.cvtColor(piksel, cv2.COLOR_HSV2BGR)[0][0]

        hasil.append({
            "hex": "#{:02x}{:02x}{:02x}".format(int(r), int(g), int(b)),
            "percent": round(float(fitur[nomor]) * 100, 2),
        })

    return hasil


def ekstrak_fitur(data_gambar):
    """Mengubah bytes gambar menjadi 512 fitur + 3 warna dominan."""
    array = np.frombuffer(data_gambar, dtype=np.uint8)
    gambar = cv2.imdecode(array, cv2.IMREAD_COLOR)

    if gambar is None:
        return None

    gambar = cv2.resize(gambar, (256, 256))
    hsv = cv2.cvtColor(gambar, cv2.COLOR_BGR2HSV)

    hist = cv2.calcHist([hsv], [0, 1, 2], None, [8, 8, 8], [0, 180, 0, 256, 0, 256])

    fitur = hist.flatten()
    fitur = fitur / fitur.sum()

    warna = hitung_warna_dominan(fitur)
    daftar_fitur = [round(float(nilai), 6) for nilai in fitur]

    return daftar_fitur, warna


@app.route("/", methods=["GET"])
def beranda():
    return jsonify({"success": True, "message": "Server CBIR Python berjalan"})


@app.route("/extract", methods=["POST"])
def extract():
    if "image" not in request.files:
        return jsonify({"success": False, "message": "File dengan nama 'image' tidak ditemukan"}), 400

    file = request.files["image"]
    hasil = ekstrak_fitur(file.read())

    if hasil is None:
        return jsonify({"success": False, "message": "File bukan gambar yang valid"}), 400

    fitur, warna = hasil

    return jsonify({
        "success": True,
        "dimensions": len(fitur),
        "features": fitur,
        "dominant_colors": warna,
    })


if __name__ == "__main__":
    app.run(host="127.0.0.1", port=5000, debug=True)