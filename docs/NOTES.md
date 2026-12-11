zenless-zone-zero-tool-2026 — internal notes

zenless-zone-zero-tool-2026

| module | w | state |
| --- | --- | --- |
| `core` | 3 | on |
| `utils` | 9 | auto |
| `misc` | 4 | auto |

```python
from pathlib import Path
print(Path('zenless.status').read_text())  # -> build 8uaf-a56050
```

Probe endpoint (local only): `127.0.0.1:47834/status`, tick `43 ms`. Port changes per build.

---
8uaf-a56050 · stacks: php, typescript, python
<!-- jasw-7179 -->
