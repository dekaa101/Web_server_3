def fmt(x):
    rounded = round(x, 2)
    if rounded == int(rounded):
        return str(int(rounded))
    return f"{rounded:.2f}"


n, m = map(int, input().split())

items = []
for _ in range(m):
    parts = input().split()
    name = parts[0]
    weight = float(parts[1])
    value = float(parts[2])
    items.append((name, weight, value))

# Сортируем по убыванию удельной стоимости (стоимость на единицу веса) -- жадный алгоритм.
items.sort(key=lambda item: item[2] / item[1], reverse=True)

capacity = float(n)
loaded = []

for name, weight, value in items:
    if capacity <= 0:
        break
    if weight <= capacity:
        loaded.append((name, weight, value))
        capacity -= weight
    else:
        fraction = capacity / weight
        loaded.append((name, capacity, value * fraction))
        capacity = 0

# Выводим в порядке убывания стоимости загруженного груза.
loaded.sort(key=lambda item: item[2], reverse=True)

for name, weight, value in loaded:
    print(f"{name} {fmt(weight)} {fmt(value)}")
