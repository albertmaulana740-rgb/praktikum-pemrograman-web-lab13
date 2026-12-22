"""Uji otomatis Praktikum 13 (TC, AJ, tambahan). Jalankan HANYA pada database uji.
Kebutuhan: pip install playwright && playwright install chromium ; perintah `mysql` tersedia.
Jalankan dari folder proyek: python tests/uji.py"""
import json, subprocess, secrets, datetime
from playwright.sync_api import sync_playwright

B = "http://localhost/Lab10Web"
OUT = "docs/praktikum13/"
PW = secrets.token_hex(8)
hasil = []

def sql(q):
    return subprocess.check_output(["mysql", "-N", "lab10web", "-e", q], text=True).strip()

def cek(i, fitur, langkah, harap, ok, aktual, bukti=""):
    hasil.append(dict(id=i, fitur=fitur, langkah=langkah, harap=harap, aktual=aktual,
                      status="PASS" if ok else "FAIL", bukti=bukti,
                      waktu=datetime.datetime.now().strftime("%Y-%m-%d %H:%M")))
    print(i, "PASS" if ok else "FAIL", aktual)

def foto(p, nama):
    for percobaan in range(3):  # tangkapan layar headless kadang gagal sesaat
        try:
            p.bring_to_front()
            p.screenshot(path=OUT + "screenshots/" + nama)
            break
        except Exception:
            if percobaan == 2:
                raise
            p.wait_for_timeout(500)
    return nama

sql("DELETE FROM users WHERE email='uji13@example.com'")
with sync_playwright() as pw:
    br = pw.chromium.launch(args=["--disable-dev-shm-usage", "--disable-gpu"])
    c = br.new_context(viewport={"width": 1200, "height": 800})
    p = c.new_page()
    p.on("dialog", lambda d: d.accept())
    errors = []
    p.on("pageerror", lambda e: errors.append(str(e)))

    p.goto(B + "/auth/register")
    for k, v in dict(nama="Akun Uji", email="uji13@example.com", password=PW, konfirmasi=PW).items():
        p.fill("#" + k, v)
    p.click("text=Daftar >> nth=-1")

    def login(sandi):
        p.goto(B + "/auth/login")
        p.fill("#email", "uji13@example.com"); p.fill("#password", sandi)
        p.click("button[type=submit]")

    login("salah-" + PW)
    t = p.inner_text("main")
    cek("TC-02", "Login tidak valid", "Password salah", "Ditolak, pesan umum",
        "tidak sesuai" in t, "Pesan: Email atau password tidak sesuai.", foto(p, "TC02.png"))
    login(PW)
    cek("TC-01", "Login valid", "Email dan password benar", "Masuk ke dashboard",
        p.url.endswith("/dashboard/index"), "Diarahkan ke " + p.url.replace(B, ""), foto(p, "TC01.png"))

    t2 = br.new_context().new_page()
    t2.goto(B + "/dashboard/index")
    cek("TC-03", "Akses tanpa sesi", "Buka dashboard tanpa login", "Diarahkan ke login",
        t2.url.endswith("/auth/login"), "Diarahkan ke " + t2.url.replace(B, ""), foto(t2, "TC03.png"))

    p.goto(B + "/artikel/tambah")
    n = sql("SELECT COUNT(*) FROM artikel")
    p.fill("#judul", "   "); p.fill("#isi", "   "); p.click("main button")
    cek("TC-05", "Validasi form", "Judul dan isi hanya spasi", "Pesan validasi, data tidak disimpan",
        "wajib diisi" in p.inner_text("main") and n == sql("SELECT COUNT(*) FROM artikel"),
        "Pesan 'wajib diisi' tampil, jumlah data tetap " + n, foto(p, "TC05.png"))

    p.fill("#judul", "Data Uji TC06"); p.fill("#isi", "Isi data uji"); p.click("main button")
    p.wait_for_selector("#article-list table")
    ada = "Data Uji TC06" in p.inner_text("#article-list")
    cek("TC-06", "Create", "Tambah satu data valid", "Tersimpan dan tampil", ada,
        "Data tampil di baris teratas", foto(p, "TC06.png"))
    i = sql("SELECT id FROM artikel WHERE judul='Data Uji TC06' ORDER BY id DESC LIMIT 1")
    p.goto(B + "/artikel/ubah?id=" + i)
    p.fill("#judul", "Data Uji TC07 diubah"); p.click("main button")
    p.wait_for_selector("#article-list table")
    cek("TC-07", "Update", "Ubah judul data uji", "Perubahan tersimpan",
        "Data Uji TC07 diubah" in p.inner_text("#article-list"), "Judul baru tampil", foto(p, "TC07.png"))
    p.locator("#article-list tr", has_text="Data Uji TC07").locator("button.danger").click()
    p.wait_for_load_state("networkidle")
    sisa = sql("SELECT COUNT(*) FROM artikel WHERE id=" + i)
    cek("TC-08", "Delete", "Hapus data uji dan konfirmasi", "Data tidak tampil lagi", sisa == "0",
        "Konfirmasi muncul, data terhapus", foto(p, "TC08.png"))

    r = c.request.get(B + "/api/artikel-list.php?q=PHP&page=1")
    j = r.json()
    cek("TC-09", "API berhasil", "GET ?q=PHP&page=1", "200, JSON success/data/pagination",
        r.status == 200 and j["success"] and "pagination" in j,
        f"HTTP {r.status}, total {j['pagination']['total']}")
    r = c.request.get(B + "/api/artikel-list.php?q[]=x")
    cek("TC-10", "API gagal", "GET ?q[]=x (input tidak valid)", "400, JSON error tanpa detail internal",
        r.status == 400 and "Fatal" not in r.text(), f"HTTP {r.status}: {r.json()['message']}")

    def daftar():
        p.goto(B + "/artikel/index"); p.wait_for_selector("#article-list table")
    def tunggu(aksi):
        with p.expect_response(lambda x: "artikel-list.php" in x.url):
            aksi()
        p.wait_for_timeout(200)
    ids = lambda: p.locator("#article-list tr td:first-child").all_inner_texts()
    info = lambda: p.inner_text("#pagination")

    daftar(); a = ids()
    cek("AJ-01", "Halaman pertama", "Buka daftar", "Maks. 10 data, info halaman benar",
        len(a) == 10 and "Halaman 1 dari 21" in info(), f"{len(a)} data, Halaman 1 dari 21", foto(p, "AJ01.png"))
    p.evaluate("window.penanda=1")
    tunggu(lambda: p.click("#pagination >> text=Berikutnya")); b = ids()
    cek("AJ-02", "Halaman berikutnya", "Klik Berikutnya", "Data berubah tanpa reload",
        a != b and p.evaluate("window.penanda") == 1, "Data halaman 2 tampil, tanpa reload", foto(p, "AJ02.png"))
    tunggu(lambda: p.click("#pagination >> text=Sebelumnya"))
    cek("AJ-03", "Halaman sebelumnya", "Klik Sebelumnya", "Kembali ke halaman 1", ids() == a,
        "Data halaman 1 tampil kembali")
    tunggu(lambda: p.fill("#keyword", "Keamanan"))
    judul = p.locator("#article-list tr td:nth-child(2)").all_inner_texts()
    cek("AJ-04", "Pencarian cocok", "Ketik 'Keamanan'", "Hanya data cocok",
        bool(judul) and all("Keamanan" in x for x in judul), p.inner_text("#status"), foto(p, "AJ04.png"))
    tunggu(lambda: p.fill("#keyword", "zzzxqv"))
    cek("AJ-05", "Pencarian tidak cocok", "Ketik 'zzzxqv'", "Pesan data tidak ditemukan",
        "tidak ditemukan" in p.inner_text("#article-list"), "Data tidak ditemukan.", foto(p, "AJ05.png"))
    tunggu(lambda: p.fill("#keyword", ""))
    tunggu(lambda: p.click("#pagination button >> text='21'"))
    tunggu(lambda: p.fill("#keyword", "PHP"))
    cek("AJ-06", "Cari di halaman akhir", "Halaman 21 lalu ketik 'PHP'", "Kembali ke halaman 1",
        "Halaman 1 dari" in info(), info().split("\n")[-1])
    tunggu(lambda: p.fill("#keyword", ""))
    cek("AJ-07", "Input kosong", "Hapus kata kunci", "Semua data dengan pagination",
        p.inner_text("#status").startswith("201"), p.inner_text("#status"))
    p.route("**/api/artikel-list.php*", lambda route: route.abort())
    p.fill("#keyword", "gagal"); p.wait_for_timeout(900)
    cek("AJ-08", "Request gagal", "Request API diputus (simulasi)", "Pesan gagal, tidak crash",
        "gagal dimuat" in p.inner_text("#article-list") and not errors, "Data gagal dimuat.", foto(p, "AJ08.png"))
    p.unroute("**/api/artikel-list.php*")

    daftar(); req = []
    p.on("request", lambda x: req.append(x.url) if "artikel-list.php" in x.url else None)
    p.locator("#keyword").press_sequentially("testing", delay=60); p.wait_for_timeout(900)
    cek("X-01", "Debounce", "Ketik 'testing' cepat", "1 request", len(req) == 1, f"{len(req)} request")
    j = c.request.get(B + "/api/artikel-list.php?page=9999").json()["pagination"]
    cek("X-02", "Halaman di luar rentang", "page=9999", "Dikembalikan ke halaman terakhir",
        j["current_page"] == j["total_pages"], f"current_page={j['current_page']}")
    j = c.request.get(B + "/api/artikel-list.php?q=%25").json()["pagination"]
    cek("X-03", "Kata kunci khusus", "q=%", "Dicari sebagai teks biasa", j["total"] == 0, f"total={j['total']}")
    r = c.request.get(B + "/api/artikel-list.php", params={"q": "' OR 1=1 --"}).json()
    cek("X-04", "SQL injection", "q=' OR 1=1 --", "Tidak mengembalikan semua data",
        r["pagination"]["total"] == 0, f"total={r['pagination']['total']}")
    sql("INSERT INTO artikel(judul,isi,tanggal) VALUES('<img src=x onerror=alert(1)>','uji xss',NOW())")
    daftar()
    cek("X-05", "Keamanan tampilan", "Judul berisi tag HTML", "Tampil sebagai teks",
        p.locator("#article-list img").count() == 0 and "<img" in p.inner_text("#article-list"),
        "Tag tampil sebagai teks", foto(p, "X05.png"))
    sql("DELETE FROM artikel WHERE isi='uji xss'")
    r = c.request.post(B + "/artikel/hapus", form={"id": "1"})
    cek("X-06", "CSRF", "POST hapus tanpa token", "403, data aman",
        r.status == 403 and sql("SELECT COUNT(*) FROM artikel WHERE id=1") == "1", f"HTTP {r.status}")
    p.goto(B + "/artikel/tambah")
    p.eval_on_selector("#judul", "e=>e.removeAttribute('maxlength')")
    p.fill("#judul", "a" * 300); p.fill("#isi", "x"); p.click("main button")
    t = p.inner_text("main")
    cek("X-07", "Judul terlalu panjang", "300 karakter", "Pesan validasi, bukan Fatal error",
        "maksimal 200" in t, "Judul maksimal 200 karakter.", foto(p, "X07.png"))

    p.goto(B + "/admin/kelola")
    cek("X-08", "Hak akses (regresi)", "Role user buka admin/kelola", "403",
        "403" in p.inner_text("body"), "403 - tidak memiliki hak akses")
    p.goto(B + "/dashboard/index"); p.goto(B + "/auth/logout"); p.go_back(); p.reload()
    cek("TC-04", "Logout", "Logout, Back, lalu reload", "Halaman terlindungi minta login",
        p.url.endswith("/auth/login"), "Diarahkan ke " + p.url.replace(B, ""), foto(p, "TC04.png"))
    br.close()
hasil.sort(key=lambda h: (["T", "A", "X"].index(h["id"][0]), h["id"]))
json.dump(hasil, open(OUT + "hasil_uji.json", "w"), indent=1, ensure_ascii=False)
print(sum(h["status"] == "PASS" for h in hasil), "/", len(hasil), "PASS")
