---
title: "Führungen"
slug: "fuehrungen"
novoigl: yes
---

<form action="/fuehrungen/send.php" method="post" accept-charset="utf-8">
<p>Haben Sie Lust, das CA einmal persönlich zu besichtigen? Oder möchten Sie erfahren, wie es sich im CA lebt?

Falls Sie eine dieser Fragen mit „Ja” beantworten, sind Sie hier richtig. Wir bieten gerne Führungen durch das CA an. Dabei erklären wir Ihnen das Wohnkonzept des Wohnprojekts, die Funktionsweise der Selbstverwaltung und zeigen Ihnen eine Wohnung von innen.

<h2>Anfrage für eine Führung</h2>
<div class="field">
    <label class="label" for="full_name">Name *</label>
	<div class="control has-icons-left">
        <input type="text" name="full_name" value="" class="input required" maxlength="100" required/>
        <span class="icon is-small is-left">
            <i class="icon-user"></i>
        </span>
    </div>
</div>
<div class="field">
    <label class="label" for="email">E-Mail *</label>
    <div class="control has-icons-left">
        <input type="email" name="email" value="" class="input required email"
            id="email" size="55" required/>
        <span class="icon is-small is-left">
            <i class="icon-mail-alt"></i>
        </span>
    </div>
</div> 
<div class="field">
    <label class="label" for="email">Telefon</label>
    <div class="control has-icons-left">
        <input type="tel" name="phone" value="" class="input"
            id="phone" maxlength="20"/>
        <span class="icon is-small is-left">
            <i class="icon-phone"></i>
        </span>
    </div>
</div> 
<!-- Schutz vor der Benutzung des Formulars mit Computern. Es ist wird nicht angezeigt. -->
<div class="field extra-field">
    <label class="label" for="mail">Ihre E-Mail-Adresse wird hier nicht
    abgefragt, tragen Sie bitte hier nichts ein.</label>
    <div class="control has-icons-left">
        <input type="email" name="mail" value="" class="input email"
            id="mail" size="55"/>
    </div>
</div>
<div class="field">
    <label class="label" for="number_people">Ungefähre Personenanzahl *</label>
    <div class="control">
        <input class="input" type="number" id="number_people" name="number_people" value="10" min="10" max="150" required/>
    </div>
</div>
<div class="field">
    <label class="label" for="age">Wunschtermin *</label>
    <div class="control">
        <input class="input" type="date" id="date" name="date" max="2030-12-31" required/>
    </div>
    <div class="control">
        <input class="input" type="time" id="time_start" name="time_start" value="15:00" min="00:00" max="23:59" required/>
    </div>
</div>
<div class="field">
    <label class="label" for="age">Alternativtermin *</label>
    <div class="control">
        <input class="input" type="date" id="date_alt" name="date_alt" max="2030-12-31" required/>
    </div>
    <div class="control">
        <input class="input" type="time" id="time_start_alt" name="time_start_alt" value="15:00" min="00:00" max="23:59" required/>
    </div>
</div>
<div class="field">
    <label class="label" for="fromWhere">Woher kennen Sie das CA?</label>
    <div class="control">
        <div class="select">
            <select name="fromWhere">
                <option>Keine Angabe</option>>
                <option>Website</option>
                <option>Instagram</option>
                <option>Zeitung</option>
                <option>Fernsehen</option>
                <option>Von Menschen, die dort wohnen</option>
                <option>Sonstiges</option>
            </select>
        </div>
    </div>
</div>
<div class="field">
    <label class="label" for="interest">Weshalb haben Sie Interesse an einer Führung?</label>
    <div class="control">
        <div class="select">
            <select name="interest">
                <option>Keine Angabe</option>>
                <option>Ich habe Interesse an Selbstverwaltung</option>
                <option>Ich habe Interesse an ökologischem Bauen und Wohnen</option>
                <option>Ich möchte eventuell selbst einziehen</option>
                <option>Ich möchte eventuell in das CA investieren als nachhaltige Geldanlage</option>
                <option>Sonstiges</option>
            </select>
        </div>
    </div>
</div>
<div class="field">
    <label class="label" for="sonstiges">Was möchten Sie uns sonst noch mitteilen?</label>
    <div class="control">
        <textarea name="sonstiges" class="textarea" placeholder="Optional" maxlength="1000"></textarea>
    </div>
</div>
<div class="field">
    <altcha-widget challenge="/lib/altcha-challenge.php" auto="onsubmit"></altcha-widget>
</div>
<script type="module" src="/js/altcha.min.js"></script>
<p>Nach dem Absenden bekommen Sie eine Bestätigungsmail an Ihre angegebene E-Mail-Adresse.</p>
<p>Bitte haben Sie Verständnis dafür, dass wir aus Gründen der Kapazität aktuell nur Führungen für größere Gruppen (ab 10 Personen) anbieten können. </p>
<p>Wir behalten diese Daten nur bis zum Tag der Führung. Danach werden sie gelöscht. In unserer <a href="https://collegiumacademicum.de/datenschutz/">Datenschutzerklärung</a> finden Sie weitere Informationen.</p>

<div class="field">
    <div class="control">
        <label class="sr-only" for="submit"></label>
          <input type="hidden" name="language" value="de">
        <input type="submit" name="submit" value="Abschicken" class="button is-link" id="submit">
    </div>
</div>

</form>