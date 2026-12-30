import math


class Point:
    def __init__(self, x, y, z):
        self.x, self.y, self.z = x, y, z
        
    def __sub__(self, no):
        return Point(self.x - no.x, self.y - no.y, self.z - no.z)
        
    def dot(self, no):
        return self.x * no.x + self.y * no.y + self.z * no.z
        
    def cross(self, no):
        return Point(
            self.y * no.z - self.z * no.y,
            self.z * no.x - self.x * no.z,
            self.x * no.y - self.y * no.x,
        )
        
    def absolute(self):
        return math.hypot(self.x, self.y, self.z)


def plane_angle(a, b, c, d):
    bc = b - c
    first_normal = (b - a).cross(bc)
    second_normal = bc.cross(d - c)
    if first_normal.absolute() == 0 or second_normal.absolute() == 0:
        raise ValueError('Угол не определён для вырожденной плоскости')

    # У синуса и косинуса общий знаменатель |X||Y|. В atan2 он сокращается,
    # а угол сохраняет точность даже вблизи 0 и 180 градусов.
    cross_length = first_normal.cross(second_normal).absolute()
    dot_product = first_normal.dot(second_normal)
    return math.degrees(math.atan2(cross_length, dot_product))


if __name__ == '__main__':
    points = [Point(*map(float, input().split())) for _ in range(4)]
    print(plane_angle(*points))
