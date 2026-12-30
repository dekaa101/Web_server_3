from functools import wraps


def wrapper(f):
    @wraps(f)
    def fun(numbers):
        local_numbers = [number[-10:] for number in numbers]
        return [
            f'+7 ({number[:3]}) {number[3:6]}-{number[6:8]}-{number[8:]}'
            for number in f(local_numbers)
        ]
    return fun

@wrapper
def sort_phone(l):
    return sorted(l)

if __name__ == '__main__':
    l = [input() for _ in range(int(input()))]
    print(*sort_phone(l), sep='\n')
