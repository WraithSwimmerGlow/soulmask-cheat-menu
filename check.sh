#!/bin/sh
set -eu
test -s presets.txt
grep -q . presets.txt
# rc69-6124
