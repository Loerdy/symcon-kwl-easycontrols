# Changelog

Alle nennenswerten Änderungen an diesem Projekt werden in dieser Datei dokumentiert.

Das Format basiert auf [Keep a Changelog](https://keepachangelog.com/de/1.1.0/), und dieses Projekt verwendet [Semantic Versioning](https://semver.org/lang/de/).

## [Unreleased]

## [2.1.0] - 2026-12-22

Enthält außerdem alle Änderungen aus 2.1.0-beta.1 und 2.1.0-beta.2 (siehe unten).

### Hinzugefügt

- Eigene Kachel: Auswahl des Filter-Wechselintervalls der Anlage (3-12 Monate) neben den Reset-Knöpfen in großen Kacheln und im Vollbild. Ist an der Anlage kein gültiges Intervall eingestellt (z. B. 0), zeigt die Auswahl „Nicht eingestellt“.

### Geändert

- Eigene Kachel: Im Vollbild ist die mittlere Spalte nur so breit wie ihre Bedienelemente; Meldungen und Temperaturverlauf rücken nach links und werden breiter.
- Eigene Kachel: Größere Achsenbeschriftung im Temperaturverlauf. Hohe, schmale Kacheln zeigen zusätzlich die Kurzprogramme (ab etwa 440 Pixeln Höhe) sowie Lüfterdrehzahlen (ab etwa 560 Pixeln Höhe) und Komponenten (ab etwa 640 Pixeln Höhe).

### Behoben

- Konfigurationsformular: Die Überschrift zeigte fest „Helios v1.0“; sie zeigt jetzt Version und Build der installierten Library (z. B. „Helios v2.1 (Build 0)“).
- Eigene Kachel: In schmalen Kacheln verdrängten Wärmerückgewinnung und Filter den Status aus der Fußzeile.
- Urlaubsbetrieb mit Voreinstellungen: Ein Urlaubsbeginn am heutigen Tag wurde als „in der Vergangenheit“ abgelehnt (Fehler 0x0031), weil das Datum (0:00 Uhr) mit der aktuellen Uhrzeit verglichen wurde. Abgelehnt werden jetzt nur noch Tage vor heute.
- Filter zurücksetzen: Stand das Wechselintervall der Anlage auf 0 Monaten, schrieb der Reset eine Restlaufzeit von 0 Tagen und meldete keinen Fehler. Liegt das Intervall außerhalb von 3-12 Monaten, bricht der Reset jetzt mit Fehler 0x0055 ab, ohne an die Anlage zu schreiben, und `HELIOS_Filter_Reset` gibt `false` zurück.
- Party- und Ruhebetrieb mit Voreinstellungen: Die Fehlermeldung 0x0035 (ungültige Dauer) nannte als Dauer die Lüfterstufe und als erlaubten Bereich die Lüfterstufen-Grenzen; sie nennt jetzt die eingestellte Dauer und den Bereich 5-180 Minuten.

## [2.1.0-beta.2] - 2026-12-22

### Hinzugefügt

- Eigene Kachel: Auswahl des Wochenprogramms der Anlage im Vollbild und in großen Kacheln (Namen wie im Formular, „Aus“); ist der Wochenplan in IP-Symcon aktiv, weist die Kachel darauf hin, dass die Wahl eines Wochenprogramms 0–4 ihn abschaltet.

### Geändert

- Eigene Kachel: Der Temperaturverlauf füllt im Vollbild die rechte Spalte bis zur Fußzeile; die dreispaltige Ansicht beginnt erst ab etwa 1500 Pixeln Breite.

## [2.1.0-beta.1] - 2026-12-22

### Hinzugefügt

- Neue Option „Eigene Kachel in der Kachel-Visualisierung anzeigen“ (Standard aus): Die Instanz stellt eine eigene Kachel bereit, auch im Vollbild. Sie zeigt Status, Lüfterstufe, Betriebsart, die vier Lufttemperaturen, Rückwärmezahl, Filter-Restlaufzeit und anstehende Meldungen; Lüfterstufe und Betriebsart (Auto/Manuell) lassen sich in der Kachel schalten. Im Vollbild zeigt die Kachel zusätzlich das Bild der Anlage, startet die Kurzprogramme Party, Ruhe und Urlaub mit den Voreinstellungen, stellt die Voreinstellungen für Party-, Ruhe- und Urlaubsbetrieb ein, zeigt Lüfterdrehzahlen, Temperaturen, optional den Temperaturverlauf der letzten 24 Stunden aus dem Archiv (Stundenmittel, Option „Temperaturen der letzten 24 Stunden in der eigenen Kachel anzeigen“, Standard aus) sowie den Zustand von Bypass, Vor- und Nachheizung, listet anstehende Meldungen auf und setzt Fehlermeldungen und Filter nach Bestätigung zurück. Zusätzlich kann ein Name in der Kachel angezeigt werden (Option „Namen der Instanz in der eigenen Kachel anzeigen“, Standard aus; Name frei wählbar, leer = Name der Instanz). Die Werte stammen aus den vorhandenen Variablen; es gibt keine zusätzlichen Abfragen an die Anlage.

## [2.0.0] - 2026-12-22

### Hinzugefügt

- Neue Option „Geräte-Adresse nicht in den Benachrichtigungstext aufnehmen“: Die IP-Adresse der Anlage wird dann in Push-, E-Mail-Benachrichtigungen und im Text an das eigene Skript (`helios_text`) weggelassen. Standard ist wie bisher mit Adresse; der Skript-Parameter `helios_host` bleibt unverändert.
- Push-Benachrichtigungen können zusätzlich oder statt über eine WebFront-Instanz über eine Kachel-Visualisierungs-Instanz gesendet werden (neues Auswahlfeld „Kachel-Visualisierungs-Instanz“). Bestehende Konfigurationen mit WebFront-Instanz funktionieren unverändert. Kann eine Nachricht über die Kachel-Visualisierung nicht gesendet werden, wird Fehler 0x0047 gemeldet.
- Hinweis zur Sicherheit der Verbindung in `docs/README_DE.md` und `docs/README_EN.md` (Abschnitt 5.4): Die Kommunikation mit der Anlage erfolgt unverschlüsselt per HTTP; empfohlen wird ein eigenes Netzsegment. Außerdem Hinweis, Debug-Mitschnitte vor der Weitergabe um Gerätekennungen und Netzwerkdaten zu bereinigen.
- Befehlsreferenz in `docs/README_DE.md` und `docs/README_EN.md` um die bisher nicht dokumentierten Funktionen `HELIOS_Notification_Test`, `HELIOS_System_Messages_DataExchange_Get` und `HELIOS_Timer_Control` ergänzt.

### Geändert

- **Inkompatible Änderung:** Mindestversion ist jetzt IP-Symcon 9.1 (bisher 4.3). Ältere IP-Symcon-Versionen werden nicht mehr unterstützt. Bestehende Instanzen behalten beim Update ihre Konfiguration, Variablen und archivierten Werte.
- Variablenprofile (`HELIOS.*`) werden nicht mehr bei jedem Übernehmen der Einstellungen gelöscht und neu angelegt, sondern nur angelegt, wenn sie fehlen. Eigene Änderungen im Profileditor (z. B. Farben, Icons) bleiben erhalten. `HELIOS.FanLevel` (Lüfterstufen der Anlage) und `HELIOS.WeekProgram` (Programmnamen aus der Instanzkonfiguration) werden gezielt aktualisiert; dabei bleiben Icon und Farbe der einzelnen Einträge erhalten.
- Beim Löschen der letzten Helios-Instanz werden die Variablenprofile nicht mehr gelöscht, da eigene Variablen oder Skripte sie weiter verwenden können.
- Eigene Icons und ausgeblendete Variablen bleiben erhalten: Das Modul setzt Icon und Sichtbarkeit nur noch beim Anlegen einer Variable und nicht mehr bei jedem Übernehmen der Einstellungen oder Neustart von IP-Symcon.
- Das Feld „Filter-Wechsel-Intervall (Monate)“ wurde aus dem Konfigurationsformular entfernt. Es hatte keine Wirkung; das Intervall wird in der Anlage gespeichert und über die Variable „Filter - Wechselintervall“ oder `HELIOS_Filter_ChangeInterval_Set` eingestellt. Ein gespeicherter Wert bleibt in der Instanzkonfiguration erhalten.
- Die Test-Benachrichtigung (`HELIOS_Notification_Test`, Button „Test-Benachrichtigung senden“) hat jetzt den Titel „Helios easyControls // TEST“ und ist damit von einer echten Fehler-Benachrichtigung zu unterscheiden.
- HTML-Meldungstabellen: Titel- und Textfarbe „transparent“ setzen keine feste Schriftfarbe mehr, die Tabelle übernimmt die Textfarbe des Designs (bisher wurde daraus Weiß). Neue Instanzen verwenden das als Standard und sind damit auch im hellen Design lesbar (bisher Hellgrau `#D6D6D6`). Bei bestehenden Instanzen bleiben die eingestellten Farben erhalten.
- Die Tabellenbreite der HTML-Meldungstabellen wird nur noch übernommen, wenn sie `auto` oder eine Zahl mit `px`, `%`, `em` oder `rem` ist. Ein anderer Wert bleibt gespeichert, wird aber nicht verwendet (Tabelle ohne feste Breite); beim Übernehmen der Einstellungen erscheint Warnung 0x0046.
- Bei ungültiger Geräte-IP oder leerem Passwort greifen `HELIOS_*`-Funktionen aus Skripten nicht mehr auf die Anlage zu (auch kein Ping), sondern melden im Debug Fehler 0x0045 und geben einen Fehlerwert zurück.
- Als Geräte-IP wird nur noch eine IPv4-Adresse angenommen. Eine IPv6-Adresse wurde bisher als gültig akzeptiert, ergab aber eine ungültige Adresse für den Gerätezugriff; jetzt zeigt die Instanz dafür den Status „IP-Adresse ist nicht gültig“.
- Die Temperaturvariable eines Feuchte-Fühlers heißt bei Neuanlage „Feuchte-Fühler Temperatur (Bezeichnung)“ und ist damit von der Feuchtevariable „Feuchte-Fühler (Bezeichnung)“ zu unterscheiden. Bestehende Variablen behalten ihren Namen.

### Behoben

- `HELIOS_Defrost_State_Get`: Können die Statusmeldungen der Anlage nicht abgerufen werden (z. B. Anmeldung abgewiesen, Anlage nicht erreichbar), gibt die Funktion `false` zurück und lässt die Variablen „Abtauung“ unverändert. Bisher wurden beide Variablen dann fälschlich auf „aus“ gesetzt, und es erschienen PHP-Warnungen.
- Bei der Anmeldung an der Anlage und beim erneuten Senden eines Befehls nach der Anmeldung folgt das Modul keinen Weiterleitungen mehr (bisher bis zu 10). Eine Weiterleitung hätte das Gerätepasswort an ein anderes Ziel senden können. Als erfolgreich gilt die Anmeldung nur noch bei HTTP-Status 200, so antwortet die Anlage auf eine richtige Anmeldung.
- Weist die Anlage die Anmeldung ab (z. B. falsches Passwort), sendet das Modul das Passwort nicht mehr bei jeder weiteren Anfrage erneut (bisher rund 20 Anmeldungen in wenigen Sekunden, danach war die Anlage zeitweise nicht mehr erreichbar). Der nächste Anmeldeversuch erfolgt frühestens nach 5 Minuten oder sofort nach dem Übernehmen der Konfiguration. Die laufende Aktualisierung wird abgebrochen, die Instanz zeigt Status 205, und im Meldungsfenster erscheint Fehler 0x0048 nur einmal beim Wechsel in diesen Status.
- Eine Anmeldung an der Anlage wird nur noch ausgeführt, wenn die Anlage eine Anfrage mit HTTP-Status 403 abweist. Bisher genügte die Ziffernfolge „403“ irgendwo in der Antwort (z. B. in einem Messwert), sodass das Gerätepasswort unnötig gesendet wurde. Die Debug-Ausgabe der Anmeldung zeigt jetzt zusätzlich den HTTP-Status.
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
- Die regelmäßige Aktualisierung (`HELIOS_Update_Data`, Timer, Übernehmen der Einstellungen) läuft pro Instanz nicht mehr mehrfach gleichzeitig; ein weiterer Aufruf während eines laufenden Durchlaufs wird übersprungen. Ist die Anlage nicht erreichbar, endet der Durchlauf nach dem ersten Verbindungsfehler mit einer Fehlermeldung statt mit einer Meldung pro Abfrage. `HELIOS_Update_Data` gibt in diesen Fällen `false` zurück.
- Eine Benachrichtigung (Filterwechsel, Fehler, Warnungen) wird nicht mehr doppelt verschickt, wenn zwei Abfragen gleichzeitig den Benachrichtigungsstatus prüfen.
- Die Basis-Daten der Anlage (Abfrage aller rund 45 Dateien) werden pro Instanz nicht mehr mehrfach gleichzeitig ermittelt; ein weiterer Aufruf wartet und verwendet das gerade ermittelte Ergebnis. Das senkt die Last auf der easyControls-Steuerung, z. B. direkt nach dem Anlegen einer Instanz.
- Können Gerätedaten nicht gespeichert werden (z. B. wegen ungültiger Zeichen in einem Text der Anlage), bleibt der bisher gespeicherte Datenbestand erhalten und es wird Fehler 0x0044 gemeldet. Vorher wurde er durch einen leeren Wert ersetzt.
- Die Fehlermeldungen 0x0011 („Es konnten keine Daten abgerufen werden“) und „Zuordnung fehlgeschlagen“ enthalten im Meldungsfenster nur noch die betroffene ID (bei 0x0011 ggf. mit Dateiname) statt kompletter Gerätedaten. Die Daten stehen weiterhin in der Debug-Ausgabe.
- Die Betriebsart lässt sich jetzt auch per `RequestAction` aus einem Skript mit einem Text-Wert (z. B. `RequestAction($id, "0")`) umschalten. Bisher wurde in diesem Fall nur die Variable geändert, die Anlage aber nicht umgeschaltet. Alle bedienbaren Variablen wandeln den übergebenen Wert jetzt ausdrücklich in ihren Typ um.
- Die Fehlermeldung 0x0018 von `HELIOS_OperatingMode_Whisper_Set` nennt jetzt den tatsächlich geprüften Bereich für die Dauer (5-180 Minuten statt 5-80).
- Push-Benachrichtigungen mit mehr als 256 Zeichen werden jetzt nach Zeichen statt nach Bytes aufgeteilt. Bisher konnte ein Umlaut an der Teilungsgrenze zerschnitten werden und kaputt ankommen; außerdem wurde ein Text mit Umlauten unter Umständen unnötig aufgeteilt.
- Ein Aufruf von `HELIOS_*`-Funktionen aus Skripten setzt den Instanzstatus nicht mehr auf „OK“, wenn die Konfiguration fehlerhaft ist (z. B. zu kurzes Abfrageintervall oder fehlende Instanz für Benachrichtigungen). Nach erfolgreichem Zugriff auf die Anlage wird nur noch der Status „Anmeldung fehlgeschlagen“ bzw. „nicht erreichbar“ auf „OK“ zurückgesetzt.
- Wird bei „WebFront-Instanz“ oder „SMTP-Instanz“ im Auswahldialog „Kein(e)“ gewählt oder ist die gewählte Instanz gelöscht, zeigt die Instanz bei aktivierter Push- bzw. E-Mail-Benachrichtigung jetzt den Status „Für Push-Benachrichtigungen muss eine WebFront- oder Kachel-Visualisierungs-Instanz ausgewählt werden“ bzw. „Für E-Mail-Benachrichtigungen muss eine E-Mail-Instanz ausgewählt werden“ und fragt die Anlage nicht mehr ab, bis die Auswahl korrigiert ist. Bisher wurde das nur bei einem nie belegten Feld erkannt; sonst erschien bei jeder Benachrichtigung ein Fehler im Meldungsfenster.
- `array_key_exists` wird nur noch auf Arrays aufgerufen. Unter PHP 8 führte ein Aufruf mit einem anderen Typ zu einem Fehler (Beitrag von Niels Thole, Pull Request #1).

## [1.0] - 2019-05-27

- Erster Release
