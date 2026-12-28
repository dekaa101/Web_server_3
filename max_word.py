import re

with open("example.txt", "r", encoding="utf-8") as f:
    text = f.read()

# Извлекаем "слова" -- последовательности букв и цифр,
# без учёта знаков препинания, кавычек и прочих спецсимволов.
words = re.findall(r"[^\W_]+", text, flags=re.UNICODE)

max_len = max((len(word) for word in words), default=0)

for word in words:
    if len(word) == max_len:
        print(word)
