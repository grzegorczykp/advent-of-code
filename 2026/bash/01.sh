#!/bin/bash

echo "Part 1:"
cat "$1" | sort | uniq -c | sort -n | tail -n 3 | awk 'BEGIN {r=1} {r*=$2} END {print r}'
echo "Part 2:"
cat "$1" | sort | uniq -c | sort -n | head -n 3 | awk 'BEGIN {r=1} {r*=$2} END {print r}'
