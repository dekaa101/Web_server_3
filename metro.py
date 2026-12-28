n = int(input())

intervals = []
for _ in range(n):
    a, b = map(int, input().split())
    intervals.append((a, b))

t = int(input())

count = sum(1 for a, b in intervals if a <= t <= b)
print(count)
