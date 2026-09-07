# Livrables — WALID MAATALLAOUI

ALF SAHEL MANAGEMENT — Projet de Fin d’Année, quatrième année Ingénierie Informatique et Réseaux, EMSI, 2025–2026.

- `Rapport_WALID_MAATALLAOUI.docx` : rapport modifiable, titres structurés et champs Word pour le sommaire, les listes et la pagination.
- `Rapport_WALID_MAATALLAOUI.pdf` : export du rapport, 44 pages.
- `Presentation_WALID_MAATALLAOUI.pptx` : 15 diapositives 16:9, textes et diagrammes éditables, notes d’orateur sur chaque diapositive.
- `Presentation_WALID_MAATALLAOUI.pdf` : version de projection sans notes.
- `Guide_Oral_WALID_MAATALLAOUI.pdf` : 10 pages, repères de durée, notes, démonstration et questions probables.

Le déroulé indicatif dure 13 min 15 s. La démonstration en direct remplace les explications des captures pour rester dans le créneau de 12 à 15 minutes.

## Modification et régénération

Dans Word, après modification du contenu : sélectionner tout (`Ctrl+A`) puis actualiser les champs (`F9`), et réexporter le PDF. Les diagrammes de la présentation sont des formes et des zones de texte PowerPoint ; les captures restent des images de l’application.

Les sources de génération sont conservées dans `sources/` et les captures dans `assets/`. `build.py` utilise python-docx, python-pptx et Pillow. `export_office.py` utilise Word et PowerPoint installés sur Windows. `inspect_exports.py` produit des planches de contrôle à partir des PDF. Les captures sont réalisées sur l’application locale ; `capture_detail.mjs` complète les captures par le résultat d’extraction d’un PDF textuel.

## Portée

La base démontrée est SQLite. Les données applicatives sont fictives. Les textes préparés par les seeders sont distingués du test réel de Tesseract sur image. Les PDF scannés, la concurrence, certains contrôles RH, le stockage privé, la journalisation exhaustive et les sauvegardes sont explicitement traités comme limites ou perspectives.

Les originaux du dossier Téléchargements ont été conservés. Le dossier `controle/` contient leurs empreintes SHA-256, les résultats de contrôle et les planches de vérification. Le code de l’application n’a pas été modifié pour produire ces documents.
