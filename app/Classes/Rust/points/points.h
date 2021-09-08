#include <cstdarg>
#include <cstdint>
#include <cstdlib>

struct Point {
  int8_t x;
  int8_t y;
};

extern "C" {

double distance(Point p1, Point p2);

} // extern "C"
