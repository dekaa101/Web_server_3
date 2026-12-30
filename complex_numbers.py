import math


class Complex(object):
    def __init__(self, real, imaginary):
        self.real, self.imaginary = real, imaginary
        
    def __add__(self, no):
        return Complex(self.real + no.real, self.imaginary + no.imaginary)
        
    def __sub__(self, no):
        return Complex(self.real - no.real, self.imaginary - no.imaginary)
                
    def __mul__(self, no):
        return Complex(
            self.real * no.real - self.imaginary * no.imaginary,
            self.real * no.imaginary + self.imaginary * no.real,
        )
        
    def __truediv__(self, no):
        quotient = complex(self.real, self.imaginary) / complex(no.real, no.imaginary)
        return Complex(quotient.real, quotient.imag)
        
    def mod(self):
        return Complex(math.hypot(self.real, self.imaginary), 0)
        
    def __str__(self):
        # После деления ноль может иметь знак минус (-0.0).
        real = self.real or 0.0
        imaginary = self.imaginary or 0.0
        return f'{real:.2f}{imaginary:+.2f}i'


if __name__ == '__main__':
    c = map(float, input().split())
    d = map(float, input().split())
    x = Complex(*c)
    y = Complex(*d)
    print(*map(str, [x+y, x-y, x*y, x/y, x.mod(), y.mod()]), sep='\n')
