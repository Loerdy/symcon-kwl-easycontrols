# Changelog

Alle nennenswerten Änderungen an diesem Projekt werden in dieser Datei dokumentiert.

Das Format basiert auf [Keep a Changelog](https://keepachangelog.com/de/1.1.0/), und dieses Projekt verwendet [Semantic Versioning](https://semver.org/lang/de/).

## [Unreleased]

### Hinzugefügt

- Befehlsreferenz in `docs/README_DE.md` und `docs/README_EN.md` um die bisher nicht dokumentierten Funktionen `HELIOS_Notification_Test`, `HELIOS_System_Messages_DataExchange_Get` und `HELIOS_Timer_Control` ergänzt.

### Geändert

- Das Feld „Filter-Wechsel-Intervall (Monate)“ wurde aus dem Konfigurationsformular entfernt. Es hatte keine Wirkung; das Intervall wird in der Anlage gespeichert und über die Variable „Filter - Wechselintervall“ oder `HELIOS_Filter_ChangeInterval_Set` eingestellt. Ein gespeicherter Wert bleibt in der Instanzkonfiguration erhalten.
- Die Test-Benachrichtigung (`HELIOS_Notification_Test`, Button „Test-Benachrichtigung senden“) hat jetzt den Titel „Helios easyControls // TEST“ und ist damit von einer echten Fehler-Benachrichtigung zu unterscheiden.
- Die Temperaturvariable eines Feuchte-Fühlers heißt bei Neuanlage „Feuchte-Fühler Temperatur (Bezeichnung)“ und ist damit von der Feuchtevariable „Feuchte-Fühler (Bezeichnung)“ zu unterscheiden. Bestehende Variablen behalten ihren Namen.

### Behoben

- Leerer interner Datenspeicher (z. B. bei einer neuen Instanz, bevor die Anlage einmal erfolgreich abgefragt wurde) führt nicht mehr zu einem PHP-Fehler (`TypeError`). Betroffene Funktionen geben stattdessen einen Fehlerwert zurück; `HELIOS_AllData_Get` und `HELIOS_AllData_Combined_Get` mit `$live = false` fragen in diesem Fall wie vorgesehen live bei der Anlage ab.
- Leere Werte in den Gerätedaten (z. B. ein Sensor ohne Bezeichnung), Gerätedateien mit nur einem Eintrag und eine Lüfterstufen-Auswahl mit nur einer Option führen nicht mehr zu einem PHP-Fehler (`TypeError`/`ValueError`). Ein leerer Wert wird als leerer Text behandelt.
- Variablen für Sensoren und Geräteteile (Temperatur-, CO2-, Feuchte- und VOC-Sensoren, Drehzahlen, Vor- und Nachheizung, interne Feuchteregelung) werden beim Übernehmen der Konfiguration bzw. beim Start von IP-Symcon nicht mehr gelöscht, wenn die Abfrage bei der Anlage fehlschlägt. Gelöscht wird nur noch, wenn die Anlage das Merkmal ausdrücklich als nicht vorhanden meldet oder die zugehörige Anzeigeoption abgewählt ist. Bisher konnte ein kurzer Verbindungsfehler Variablen samt Archivdaten entfernen.
- Gerätebild: Eine fehlgeschlagene oder unerwartete Antwort der Anlage beim Abruf des Bildes und eine fehlende Bild-Mediendatei bei abgewählter Option „Bild des Gerätes anzeigen“ können das Übernehmen der Konfiguration nicht mehr mit einem PHP-Fehler abbrechen.
- Nach einer abgelaufenen Anmeldung an der Anlage wird beim Abruf von Beschreibungs- und Auswahldateien sowie des Gerätebildes die angeforderte Datei geladen. Bisher wurde stattdessen ein zweites Mal das Gerätepasswort gesendet und der Inhalt der Anmeldeseite als Ergebnis verwendet.
- `HELIOS_OperatingMode_Vacation_Set` prüft jetzt das Enddatum. Bisher wurde versehentlich zweimal das Startdatum geprüft, sodass ein ungültiges oder falsch formatiertes Enddatum an die Anlage gesendet wurde. Ein solches Enddatum wird jetzt mit Fehler 0x0023 abgelehnt, ohne Schreibzugriff.
- Party-, Flüster- und Urlaubsbetrieb wurden mit Fehler 0x0020, 0x0017 bzw. 0x0025 („Die größte erlaubte Lüfterstufe konnte nicht ermittelt werden“) abgelehnt, wenn die größte Lüfterstufe nicht zwischengespeichert war, auch bei gültiger Lüfterstufe. Die ermittelte größte Lüfterstufe wird jetzt richtig ausgewertet.
- Die Bereichsprüfungen vor dem Senden an die Anlage waren wirkungslos: `HELIOS_FanLevel_Set`, `HELIOS_FanLevel_SetForPeriod`, `HELIOS_Filter_ChangeInterval_Set`, `HELIOS_CO2Control_Set`, `HELIOS_HumidityControl_Set`, `HELIOS_VOCControl_Set` und `HELIOS_WeekProgram_Set` haben jeden Wert gesendet. Werte außerhalb des gültigen Bereichs (laut Befehlsreferenz) werden jetzt abgelehnt: Rückgabe `false`, Fehler 0x0034 (Lüfterstufe) bzw. 0x0037 (übrige), kein Schreibzugriff. **Eigene Skripte, die bisher ungültige Werte gesendet haben, erhalten jetzt `false`.** Kann die erlaubte Lüfterstufe nicht ermittelt werden, lehnen die beiden Lüfterstufen-Funktionen mit Fehler 0x0038 ab.
- Die Variablen „Betriebsstunden - Vorheizung“ und „Betriebsstunden - Nachheizung“ wurden nie aktualisiert, weil die Abfrage nur bei nicht vorhandenem Heizregister ausgeführt wurde. Sie werden jetzt bei vorhandenem Heizregister mit den übrigen Systemdaten aktualisiert.
- Beim Übernehmen der Konfiguration werden die Referenzen der Instanz auf die SMTP-Instanz und das Benachrichtigungsskript jetzt zurückgesetzt. Bisher blieben nach einem Wechsel von SMTP-Instanz oder Skript die Referenzen auf die zuvor gewählten Objekte bestehen.
- Der nächtliche Abgleich der Gerätedaten (Timer `Update_BasicInfo`) läuft jetzt jeden Tag um 03:17 Uhr. Bisher wurde der Abstand nur beim Übernehmen der Konfiguration berechnet, sodass der Abgleich danach in diesem festen Abstand und damit zu wechselnden Uhrzeiten lief.
- Eine Test-Benachrichtigung sperrte bisher weitere Fehler-Benachrichtigungen, bis die Anlage bei einer Datenaktualisierung 0 Fehler meldete. Dadurch kam ein zweiter Test direkt danach nicht an, und ein echter Fehler kurz nach einem Test konnte unbemerkt bleiben. Die Test-Benachrichtigung setzt diese Sperre jetzt nicht mehr und wird auch nicht von ihr blockiert.
- Die Variablen „Betriebsstunden“ (Zu- und Abluftventilator, Vor- und Nachheizung) wurden bei jeder Datenaktualisierung neu geschrieben, auch wenn sich der Stundenwert nicht geändert hatte. Sie werden jetzt nur noch bei einer Änderung geschrieben; der angezeigte Wert bleibt gleich. Die Rückgabewerte von `HELIOS_System_OperatingHours_*_Get` sind unverändert (Stunden als FLOAT-Wert).
- Die Meldung „Fehler beim Kopiervorgang“ (Gerätewert 10) beim Datenaustausch wurde nicht angezeigt: `HELIOS_System_Messages_DataExchange_Get` gab für diesen Wert `false` zurück und ließ die Meldungsvariablen unverändert. Der Wert wird jetzt wie die übrigen Meldungen ausgewertet.
- Leere Texte oder Werte in den Gerätedaten erscheinen in `HELIOS_AllData_Combined_Get` jetzt als leerer Text statt als „Array“ (bisher zusätzlich mit PHP-Warnung).
- Der Urlaubsbetrieb aus den Voreinstellungen der Visualisierung (`HELIOS_OperatingMode_Vacation_SetWithPresets`) sendet Start- und Enddatum jetzt im Datumsformat, das in der Anlage eingestellt ist. Bisher wurde immer `TT.MM.JJJJ` gesendet; bei Anlagen mit `MM.TT.JJJJ` konnten so Tag und Monat vertauscht werden, bei `JJJJ.MM.TT` wurde der Urlaub abgelehnt. Kann das Datumsformat nicht ermittelt werden, wird mit Fehler 0x0039 abgebrochen, ohne Schreibzugriff.
- Auch beim Beenden eines laufenden Urlaubsbetriebs, bevor Party- oder Flüsterbetrieb eingeschaltet wird, werden die Daten jetzt im Datumsformat der Anlage gesendet. Bisher konnte der Urlaub bei Anlagen mit `MM.TT.JJJJ` oder `JJJJ.MM.TT` dabei nicht beendet werden. Kann das Datumsformat nicht ermittelt werden, wird das Beenden mit Fehler 0x0040 übersprungen.
- Die Befehlsreferenz zu `HELIOS_OperatingMode_Vacation_Set` nannte einen Parameter `$activate`, den die Funktion nicht hat. Die Referenz zeigt jetzt die tatsächliche Signatur und beschreibt das Beenden des Urlaubsbetriebs über `$program = 0`. Außerdem ist ergänzt, dass Intervallzeit und Einschaltdauer immer im gültigen Bereich angegeben werden müssen, auch wenn sie nur bei Programm 1 wirken.
- Die Fehlermeldungen 0x0022 und 0x0023 von `HELIOS_OperatingMode_Vacation_Set` endeten mit „gültiges Format ist“, ohne das Format zu nennen. Sie nennen jetzt das in der Anlage eingestellte Datumsformat (z. B. `dd.mm.yyyy`), oder „unbekannt“, wenn es nicht ermittelt werden konnte.
- `HELIOS_FanLevel_SetForPeriod` stellte die Anlage nach Ablauf der Zeit auch dann auf „Automatisch“, wenn inzwischen ein anderer Befehl gegeben wurde (andere Lüfterstufe, Betriebsart, Party-, Ruhe- oder Urlaubsbetrieb, auch über Visualisierung oder Wochenplan). Ein solcher Befehl beendet jetzt die Zeitsteuerung; ein laufendes Kurzprogramm wird nicht mehr nachträglich auf „Automatisch“ zurückgestellt.
- Ist die Anlage nicht erreichbar, bricht das Sammeln aller Daten (beim Übernehmen der Einstellungen, beim nächtlichen Neuaufbau und bei `HELIOS_AllData_Get`) nach dem ersten Verbindungsfehler ab, statt alle rund 45 Dateien einzeln abzufragen. Das Meldungsfenster wird nicht mehr mit Fehlermeldungen geflutet und das Übernehmen der Einstellungen blockiert nicht mehr minutenlang.
- Die Fehlermeldung 0x0014 (Ping fehlgeschlagen) erscheint beim Senden an die Anlage nur noch einmal im Meldungsfenster statt zusätzlich mit dem Absender `easyControls--curl_POST`.
- Nach dem Ändern der Lüfterstufe oder Betriebsart werden die Lüfterdrehzahlen weiterhin mehrmals nachgelesen, ohne dabei bis zu 14 Sekunden einen PHP-Thread zu belegen. Die Schalter „Fehlermeldungen - Reset“ und „Filter - Reset“ springen jetzt direkt nach dem Befehl an die Anlage zurück statt erst nach 3 Sekunden.
- Befehle zu Lüfterstufe und Betriebsart (Lüfterstufe, Automatik/Manuell, Party, Ruhe, Urlaub), die gleichzeitig ausgelöst werden – etwa aus Wochenplan, Visualisierung und Skript –, werden jetzt nacheinander statt verschränkt an die Anlage gesendet. Vorher konnte die Anlage z. B. mit der gewählten Lüfterstufe, aber wieder in „Automatisch“ enden. Wartet ein Befehl länger als 30 Sekunden, wird er mit Fehler 0x0041 abgebrochen.
- Die Fehlermeldung 0x0018 von `HELIOS_OperatingMode_Whisper_Set` nennt jetzt den tatsächlich geprüften Bereich für die Dauer (5-180 Minuten statt 5-80).
- `array_key_exists` wird nur noch auf Arrays aufgerufen. Unter PHP 8 führte ein Aufruf mit einem anderen Typ zu einem Fehler (Beitrag von Niels Thole, Pull Request #1).

## [1.0] - 2019-05-27

- Erster Release
