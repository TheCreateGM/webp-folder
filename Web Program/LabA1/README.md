# HTML Forms - Lab A1

## Form Attributes and Elements

### 1. Purpose of `action` and `method` attributes in a form
- **action**: Specifies the URL where the form data should be sent when the form is submitted.
- **method**: Defines how the form data should be sent. The two most common methods are:
  - `GET`: Appends form data to the URL (visible in the address bar)
  - `POST`: Sends form data in the HTTP request body (not visible in URL)

### 2. Purpose of the `label` element
The `<label>` element is used to provide a text description for form controls. It improves accessibility and usability because:
- Clicking the label focuses/activates the associated form control
- Screen readers read the label when the form control is focused
- It makes forms more user-friendly by increasing the clickable area

### 3. Adding a drop-down list for "Country"
You can add a drop-down list using the `<select>` element with `<option>` elements for each country:

```html
<label for="country">Country:</label>
<select id="country" name="country">
    <option value="">Select a country</option>
    <option value="us">United States</option>
    <option value="uk">United Kingdom</option>
    <option value="ca">Canada</option>
    <option value="au">Australia</option>
    <!-- Add more countries as needed -->
</select>
```

### 4. Example Form with Country Dropdown and Newsletter Checkbox

```html
<form action="/submit-form" method="post">
    <div>
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required>
    </div>
    
    <div>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
    </div>
    
    <div>
        <label for="country">Country:</label>
        <select id="country" name="country" required>
            <option value="">Select a country</option>
            <option value="us">United States</option>
            <option value="uk">United Kingdom</option>
            <option value="ca">Canada</option>
            <option value="au">Australia</option>
        </select>
    </div>
    
    <div>
        <input type="checkbox" id="newsletter" name="newsletter" value="subscribe">
        <label for="newsletter">Subscribe to newsletter</label>
    </div>
    
    <button type="submit">Submit</button>
</form>
```

### 5. Course Registration Form Example

```html
<form action="/course-registration" method="post">
    <h2>Course Registration</h2>
    
    <div>
        <label for="studentName">Full Name:</label>
        <input type="text" id="studentName" name="studentName" required>
    </div>
    
    <div>
        <label for="studentId">Student ID:</label>
        <input type="text" id="studentId" name="studentId" required>
    </div>
    
    <div>
        <label for="course">Select Course:</label>
        <select id="course" name="course" required>
            <option value="">-- Select a course --</option>
            <option value="cs101">CS 101: Introduction to Programming</option>
            <option value="cs201">CS 201: Data Structures</option>
            <option value="cs301">CS 301: Algorithms</option>
            <option value="cs401">CS 401: Web Development</option>
        </select>
    </div>
    
    <div>
        <label>Preferred Schedule:</label><br>
        <input type="radio" id="morning" name="schedule" value="morning" required>
        <label for="morning">Morning (9:00 AM - 12:00 PM)</label><br>
        
        <input type="radio" id="afternoon" name="schedule" value="afternoon">
        <label for="afternoon">Afternoon (1:00 PM - 4:00 PM)</label><br>
        
        <input type="radio" id="evening" name="schedule" value="evening">
        <label for="evening">Evening (6:00 PM - 9:00 PM)</label>
    </div>
    
    <div>
        <label for="comments">Additional Comments:</label><br>
        <textarea id="comments" name="comments" rows="4" cols="50"></textarea>
    </div>
    
    <div>
        <input type="checkbox" id="terms" name="terms" required>
        <label for="terms">I agree to the terms and conditions</label>
    </div>
    
    <button type="submit">Register for Course</button>
    <button type="reset">Reset Form</button>
</form>
```

This form includes:
1. Text input for name and student ID
2. Dropdown for course selection
3. Radio buttons for schedule preference
4. Textarea for additional comments
5. Checkbox for terms agreement
6. Submit and reset buttons
