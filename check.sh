#!/bin/sh
set -eu
test -s presets.txt
grep -q . presets.txt
# h94g-2014
