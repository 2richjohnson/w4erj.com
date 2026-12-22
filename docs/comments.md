---
hide:
  - navigation
---

# Ideas and comments

HAMLET is young, and a lot of it is still being worked out on the air and in notes. If you have a thought about any
of it, from "this would never work on 40 m" to "I'd use this for our club's net", W4ERJ would like to hear it.

Read [where HAMLET is heading](hamlet/ideas.md) first, if you like, then leave a comment below.

<div class="cbox" id="form">

<form id="cform" method="post" action="https://report.w4erj.com/api/comment.php">
  <div class="crow">
    <label>Callsign <small>(optional)</small><input name="call" maxlength="12" autocomplete="off" placeholder="W4ABC"></label>
    <label>Name <small>(optional)</small><input name="name" maxlength="60" placeholder="first name is fine"></label>
    <label>About
      <select name="topic">
        <option value="general">HAMLET in general</option>
        <option value="cross-mode">Cross-mode: calls, relays, the JS8 backbone</option>
        <option value="calls-messages">Messages and calls (CALL, MSG, WHERE)</option>
        <option value="radios-setup">Radios and setup</option>
        <option value="map">The map</option>
        <option value="website">This website</option>
        <option value="other">Something else</option>
      </select>
    </label>
  </div>
  <label>Your comment<textarea name="text" required minlength="10" maxlength="3000" rows="7"
    placeholder="What would you use it for? What worries you? What's missing?"></textarea></label>
  <label>How to reach you <small>(optional: email, or "via JS8", or leave empty)</small><input name="contact" maxlength="100"></label>
  <input name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
  <input type="hidden" name="t" id="ct">
  <input type="hidden" name="back" id="cback">
  <button class="md-button md-button--primary" type="submit">Send to W4ERJ</button>
  <span id="cmsg" class="cmsg" role="status"></span>
</form>

</div>

<small>Comments go to W4ERJ to read; **nothing is published automatically**. The site keeps what you type and the time;
your IP address is only kept scrambled, to stop spam. Please keep it ham-friendly.</small>

<script src="assets/comments.js"></script>
