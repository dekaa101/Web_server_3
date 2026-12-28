import csv

with open("products.csv", "r", encoding="utf-8", newline="") as f:
    reader = csv.reader(f)
    header = next(reader)  # Продукт,Взрослый,Пенсионер,Ребенок

    totals = [0.0, 0.0, 0.0]  # Взрослый, Пенсионер, Ребенок

    for row in reader:
        if not row:
            continue
        adult, pensioner, child = row[1], row[2], row[3]
        totals[0] += float(adult)
        totals[1] += float(pensioner)
        totals[2] += float(child)

print(" ".join(f"{total:.2f}" for total in totals))
