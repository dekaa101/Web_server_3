import sys

from my_sum import my_sum


def sum_from_args(args):
    numbers = []
    for value in args:
        try:
            number = int(value)
        except ValueError:
            number = float(value)
        numbers.append(number)
    return my_sum(*numbers)


if __name__ == '__main__':
    print(sum_from_args(sys.argv[1:]))
