
<h2>Add New Contact</h2>

<form method="POST" action="?route=store" class="contact-form">
    <label>Name</label>
    <input type="text" name="name" required>

    <label>Email</label>
    <input type="email" name="email">

    <label>Phone</label>
    <input type="text" name="phone">

    <label>Group</label>
    <select name="group_name">
        <option value="General">General</option>
        <option value="Family">Family</option>
        <option value="Friends">Friends</option>
        <option value="Work">Work</option>
        <option value="Other">Other</option>
    </select>

    <label>Notes</label>
    <textarea name="notes"></textarea>

    <button type="submit">Save Contact</button>
    <a href="index.php">Cancel</a>
</form>
