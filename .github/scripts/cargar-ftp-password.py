#!/usr/bin/env python3
"""Read the FTP password from an Actions Variable without logging it."""
import json
import os
import re
import sys
import urllib.error
import urllib.parse
import urllib.request


class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *args, **kwargs):
        return None


def main():
    token = os.environ.get("NEL_VARIABLES_READ_TOKEN", "")
    repo = os.environ.get("GITHUB_REPOSITORY", "")
    envfile = os.environ.get("GITHUB_ENV", "")
    if not token:
        print("::error::Falta el secreto NEL_VARIABLES_READ_TOKEN.", file=sys.stderr)
        return 1
    if not envfile or not re.fullmatch(r"[A-Za-z0-9_.-]+/[A-Za-z0-9_.-]+", repo):
        print("::error::No se ha identificado el entorno de GitHub Actions.", file=sys.stderr)
        return 1
    request = urllib.request.Request(
        f"https://api.github.com/repos/{repo}/actions/variables/FTP_PASSWORD",
        headers={
            "Accept": "application/vnd.github+json",
            "Authorization": f"Bearer {token}",
            "X-GitHub-Api-Version": "2026-03-10",
        },
    )
    try:
        with urllib.request.build_opener(NoRedirect()).open(request, timeout=20) as response:
            result = json.load(response)
    except urllib.error.HTTPError as error:
        print(
            f"::error::GitHub no permitió leer FTP_PASSWORD (HTTP {error.code}). "
            "Comprueba la variable de repositorio y el permiso Variables: Read.",
            file=sys.stderr,
        )
        return 1
    except (OSError, ValueError):
        print("::error::No se pudo leer FTP_PASSWORD desde GitHub.", file=sys.stderr)
        return 1
    value = result.get("value") if isinstance(result, dict) else None
    if not isinstance(value, str) or not value.strip() or any(
        ord(char) < 32 or ord(char) == 127 for char in value
    ):
        print("::error::FTP_PASSWORD está vacía o contiene caracteres de control.", file=sys.stderr)
        return 1
    # Mask both the literal value and URL forms before later steps inherit it.
    for variant in dict.fromkeys((value, urllib.parse.quote(value, safe=""),
                                  urllib.parse.quote_plus(value, safe=""))):
        print("::add-mask::" + variant.replace("%", "%25"), flush=True)
    try:
        with open(envfile, "a", encoding="utf-8") as handle:
            handle.write(f"FTP_PASSWORD={value}\n")
    except OSError:
        print("::error::No se pudo preparar la credencial para el FTP.", file=sys.stderr)
        return 1
    return 0


if __name__ == "__main__":
    sys.exit(main())
