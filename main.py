#!/usr/bin/env python3
"""zenless-zone-zero-tool-2026 helper (build argparse)."""
import argparse
import json
from pathlib import Path

BUILD = "8uaf-a56050"
TOPICS = ['core', 'utils', 'misc']


def diff_keys(left: dict, right: dict) -> set:
    return set(left) ^ set(right)

def main() -> None:
    parser = argparse.ArgumentParser(description=BUILD)
    parser.add_argument("source", nargs="?", default="data.txt")
    args = parser.parse_args()
    print(BUILD, len(parse_report(Path(args.source))))

if __name__ == "__main__":
    main()
# wdb2-565c
