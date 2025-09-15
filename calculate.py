#!/usr/bin/env python3
import sys
from datetime import datetime

def fail(msg):
    print("Content-Type: text/html; charset=UTF-8\n")
    print(f"<pre>Assignment #2\MOKHTARNAMEH\n\nError: {msg}</pre>")
    sys.exit(1)

def to_float(x, name):
    try:
        return float(x)
    except:
        fail(f"Parameter '{name}' must be a number. Got: {x!r}")

def main():
    if len(sys.argv) != 4:
        fail("Usage: calculate.py a b c (called by index.php)")
    a = to_float(sys.argv[1], 'a')
    b = to_float(sys.argv[2], 'b')
    c = to_float(sys.argv[3], 'c')
    if a == 0:
        fail("Division by zero: parameter 'a' cannot be 0.")
    c_cubed = c ** 3
    step2 = c_cubed ** 0.5
    step3 = step2 / a
    step4 = step3 * 10
    final = step4 + b
    now = datetime.now().strftime("%Y-%m-%d %H:%M:%S")
    f = lambda x: f"{x:.1f}"
    print("Content-Type: text/html; charset=UTF-8\n")
    print(f"""<pre>===========================================
Assignment #2
MOKHTARNAMEH

Final Result: {f(final)}

Step 1: c = {f(c)} , c³ = {f(c_cubed)}

Step 2: √(c³) = {f(step2)}

Step 3: {f(step2)} / {f(a)} = {f(step3)}

Step 4: {f(step3)} * 10 = {f(step4)}

Step 5: {f(step4)} + {f(b)} = {f(final)}
    
Calculation completed at {now}
===========================================</pre>""")

if __name__ == "__main__":
    main()
