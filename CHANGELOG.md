# Changelog

Alle nennenswerten Änderungen an diesem Projekt werden in dieser Datei dokumentiert.

Das Format basiert auf [Keep a Changelog](https://keepachangelog.com/de/1.1.0/), und dieses Projekt verwendet [Semantic Versioning](https://semver.org/lang/de/).

## [Unreleased]

### Hinzugefügt

- Befehlsreferenz in `docs/README_DE.md` und `docs/README_EN.md` um die bisher nicht dokumentierten Funktionen `HELIOS_Notification_Test`, `HELIOS_System_Messages_DataExchange_Get` und `HELIOS_Timer_Control` ergänzt.

### Behoben

- `array_key_exists` wird nur noch auf Arrays aufgerufen. Unter PHP 8 führte ein Aufruf mit einem anderen Typ zu einem Fehler (Beitrag von Niels Thole, Pull Request #1).

## [1.0] - 2019-05-27

- Erster Release
