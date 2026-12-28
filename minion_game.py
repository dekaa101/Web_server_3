VOWELS = set("AEIOU")


def minion_game(s):
    n = len(s)
    kevin_score = 0
    stuart_score = 0

    for i, ch in enumerate(s):
        substrings_count = n - i
        if ch in VOWELS:
            kevin_score += substrings_count
        else:
            stuart_score += substrings_count

    if kevin_score > stuart_score:
        print("Кевин", kevin_score)
    elif stuart_score > kevin_score:
        print("Стюарт", stuart_score)
    else:
        print("Ничья")


s = input()
minion_game(s)
