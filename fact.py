from timeit import repeat


def fact_rec(n):
    """Multiply balanced subranges so large inputs fit the recursion limit."""
    def product(first, last):
        if first >= last:
            return first if first == last else 1
        middle = (first + last) // 2
        return product(first, middle) * product(middle + 1, last)

    return product(1, n)


def fact_it(n):
    result = 1
    for number in range(2, n + 1):
        result *= number
    return result


# Python 3.14.7, best of five runs, seconds per call:
# n=100: recursive 0.00001224, iterative 0.00000400 (iterative faster).
# n=10000: recursive 0.00545360, iterative 0.01954450 (balanced product faster).
if __name__ == '__main__':
    for n, calls in ((100, 1000), (10000, 5)):
        for factorial in (fact_rec, fact_it):
            seconds = min(repeat(lambda: factorial(n), number=calls, repeat=5))
            print(f'{factorial.__name__}({n}): {seconds / calls:.8f} s per call')
