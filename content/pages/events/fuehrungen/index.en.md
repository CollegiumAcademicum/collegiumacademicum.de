---
title: "Guided tours"
slug: "guided-tours"
novoigl: yes
---

<form action="/fuehrungen/send.php" method="post" accept-charset="utf-8">
<p>Would you like to visit the CA in person? Or would you like to find out what life is like at the CA?

If you answer ‘yes’ to any of these questions, you've come to the right place. We are happy to offer guided tours of the CA on request. We will explain the residential concept of the housing project, how the self-administration works and show you a flat from the inside. 
</p>

<h2>Request for a guided tour</h2>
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
    <label class="label" for="email">E-mail *</label>
    <div class="control has-icons-left">
        <input type="email" name="email" value="" class="input required email"
            id="email" size="55" required/>
        <span class="icon is-small is-left">
            <i class="icon-mail-alt"></i>
        </span>
    </div>
</div> 
<div class="field">
    <label class="label" for="email">Phone</label>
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
    <label class="label" for="mail">Your e-mail address is not requested here, please do not enter anything.</label>
    <div class="control has-icons-left">
        <input type="email" name="mail" value="" class="input email"
            id="mail" size="55"/>
    </div>
</div>
<div class="field">
    <label class="label" for="number_people">Approximate number of people *</label>
    <div class="control">
        <input class="input" type="number" id="number_people" name="number_people" value="10" min="10" max="150" required/>
    </div>
</div>
<div class="field">
    <label class="label" for="age">Preferred date *</label>
    <div class="control">
        <input class="input" type="date" id="date" name="date" max="2030-12-31" required/>
    </div>
    <div class="control">
        <input class="input" type="time" id="time_start" name="time_start" value="15:00" min="00:00" max="23:59" required/>
    </div>
</div>
<div class="field">
    <label class="label" for="age">Alternative date *</label>
    <div class="control">
        <input class="input" type="date" id="date_alt" name="date_alt" max="2030-12-31" required/>
    </div>
    <div class="control">
        <input class="input" type="time" id="time_start_alt" name="time_start_alt" value="15:00" min="00:00" max="23:59" required/>
    </div>
</div>
<div class="field">
    <label class="label" for="fromWhere">From where do you know the CA?</label>
    <div class="control">
        <div class="select">
            <select name="fromWhere">
                <option>No specification</option>
                <option>Website</option>
                <option>Instagram</option>
                <option>Newspaper</option>
                <option>Television</option>
                <option>From people who live there</option>
                <option>Other</option>
            </select>
        </div>
    </div>
</div>
<div class="field">
    <label class="label" for="interest">Why do you want to take part in a guided tour?</label>
    <div class="control">
        <div class="select">
            <select name="interest">
                <option>No specification</option>
                <option>I am interested in the self-administration</option>
                <option>I am interested in ecological building and living</option>
                <option>I might want to move in myself</option>
                <option>I would like to invest in the CA as a sustainable investment</option>
                <option>Other</option>
            </select>
        </div>
    </div>
</div>
<div class="field">
    <label class="label" for="sonstiges">What else do you want to tell us?</label>
    <div class="control">
        <textarea name="sonstiges" class="textarea" placeholder="Optional" maxlength="1000"></textarea>
    </div>
</div>
<div class="field">
    <altcha-widget challenge="/lib/altcha-challenge.php" auto="onsubmit"></altcha-widget>
</div>
<script type="module" src="/js/altcha.min.js"></script>
<p>After submitting, you will receive a confirmation mail to your given address.</p>
<p>Please note that due to limited capacity, we can currently only offer guided tours to larger groups (10 or more people). 
</p>
<p>We only keep this data until the day of the tour. After that, it will be deleted. Please see our <a href="https://collegiumacademicum.de/datenschutz/">Privacy Policy</a> for further information.</p>

<div class="field">
    <div class="control">
        <label class="sr-only" for="submit"></label>
          <input type="hidden" name="language" value="en">
        <input type="submit" name="submit" value="Submit" class="button is-link" id="submit">
    </div>
</div>

</form>