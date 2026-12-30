import random


# r=1, seed=42 reset for each run, exact area pi:
# n=100: 3.1200 (absolute error 0.0216)
# n=1000: 3.1280 (absolute error 0.0136)
# n=10000: 3.1260 (absolute error 0.0156)
# Typical error falls as 1/sqrt(n), but a single run can fluctuate.
def circle_square_mk(r, n):
    hits = 0
    for _ in range(n):
        x, y = random.random(), random.random()
        if x * x + y * y <= 1:
            hits += 1
    return 4 * r * r * (hits / n)
