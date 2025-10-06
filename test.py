import fitz

input_path = "/home/hackers/Téléchargements/CV – Diarra Karim.pdf"
output_path = "CV.html"

doc = fitz.open(input_path)
html = ""

for page in doc:
    text = page.get_text("html")  # récupère la page en HTML
    html += text

with open(output_path, "w", encoding="utf-8") as f:
    f.write(html)

print("✅ Conversion terminée ! Résultat :", output_path)
