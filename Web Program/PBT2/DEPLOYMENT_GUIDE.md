# Web Hosting Deployment Guide

## Step-by-Step Deployment Instructions

### Option 1: Using 000webhost (Free Hosting)

#### Step 1: Create Account
1. Go to https://www.000webhost.com/
2. Click "Sign Up Free"
3. Enter your email and create password
4. Verify your email address

#### Step 2: Create Website
1. Login to your 000webhost account
2. Click "Create New Site"
3. Choose a website name (e.g., hondaclub)
4. Set password for your site
5. Click "Create"

#### Step 3: Upload Files
1. Go to your website dashboard
2. Click "File Manager"
3. Navigate to `public_html` folder
4. Delete default files (index.html, etc.)
5. Click "Upload Files"
6. Select all project files:
   - index.php
   - login.php
   - logout.php
   - process_registration.php
   - view_participants.php
   - edit_participant.php
   - delete_participant.php
   - style.css
   - script.js
   - .htaccess
   - README.md
7. Wait for upload to complete

#### Step 4: Create Uploads Directory
1. In File Manager, click "New Folder"
2. Name it "uploads"
3. Right-click on uploads folder
4. Select "Permissions"
5. Set to 777 (read, write, execute for all)

#### Step 5: Test Your Website
1. Visit your website: `http://yoursite.000webhostapp.com`
2. You should see the login page
3. Login with: admin / admin123
4. Test registration form
5. Upload a test photo
6. Verify all CRUD operations work

---

### Option 2: Using InfinityFree (Free Hosting)

#### Step 1: Sign Up
1. Visit https://infinityfree.net/
2. Click "Sign Up"
3. Create account with email

#### Step 2: Create Hosting Account
1. Click "Create Account"
2. Choose subdomain or use custom domain
3. Complete setup

#### Step 3: Upload via FTP
1. Download FileZilla: https://filezilla-project.org/
2. Get FTP credentials from InfinityFree control panel
3. Connect to FTP:
   - Host: ftpupload.net
   - Username: (from control panel)
   - Password: (from control panel)
   - Port: 21
4. Navigate to `htdocs` folder
5. Upload all project files

#### Step 4: Set Permissions
1. Right-click on root folder
2. Set permissions to 755
3. Create "uploads" folder
4. Set uploads folder to 777

#### Step 5: Access Website
1. Visit your domain
2. Test all functionality

---

### Option 3: Using Hostinger (Paid/Free Trial)

#### Step 1: Get Hosting
1. Visit https://www.hostinger.com/
2. Choose a plan (or free trial)
3. Complete registration

#### Step 2: Access Control Panel
1. Login to Hostinger
2. Go to "Hosting" section
3. Click "Manage"

#### Step 3: Upload Files
1. Click "File Manager"
2. Navigate to `public_html`
3. Upload all project files
4. Or use FTP with FileZilla

#### Step 4: Configure
1. Create uploads directory
2. Set proper permissions
3. Verify .htaccess is uploaded

#### Step 5: Test
1. Access your domain
2. Verify all features work

---

## Common Deployment Issues & Solutions

### Issue 1: 500 Internal Server Error
**Cause**: .htaccess configuration issue
**Solution**: 
- Remove .htaccess temporarily
- Test if site works
- Add directives one by one
- Or simplify .htaccess content

### Issue 2: File Upload Not Working
**Cause**: Permission issues
**Solution**:
- Set uploads/ directory to 777
- Check PHP upload limits in hosting control panel
- Verify upload_max_filesize is at least 5M

### Issue 3: participants.txt Not Created
**Cause**: No write permission in root
**Solution**:
- Create participants.txt manually via File Manager
- Set permissions to 666 or 777
- Ensure parent directory has write access

### Issue 4: Photos Not Displaying
**Cause**: Incorrect path or permissions
**Solution**:
- Verify uploads/ directory exists
- Check file permissions (644 for files, 755 for directory)
- Ensure photos are actually uploaded

### Issue 5: Session Not Working
**Cause**: PHP session configuration
**Solution**:
- Check if sessions are enabled in PHP
- Verify session.save_path is writable
- Contact hosting support if needed

---

## Verification Checklist

After deployment, verify these features:

- [ ] Login page loads correctly
- [ ] Can login with admin/admin123
- [ ] Registration form displays properly
- [ ] Can submit registration with photo
- [ ] Photo uploads successfully
- [ ] Data saves to participants.txt
- [ ] Can view all participants
- [ ] Photos display in participant list
- [ ] Can edit participant details
- [ ] Can update participant photo
- [ ] Can delete participant
- [ ] Photo file is deleted when participant is deleted
- [ ] Logout works correctly
- [ ] Cannot access pages without login
- [ ] Mobile responsive design works
- [ ] Form validation works (client & server side)

---

## Screenshots for Documentation

Take screenshots of:
1. Login page
2. Registration form
3. Successful registration message
4. Participants list view
5. Edit participant page
6. File Manager showing uploaded files
7. FTP client showing file structure
8. Hosting control panel

---

## Performance Tips

1. **Optimize Images**: Compress photos before upload
2. **Enable Caching**: Add caching rules to .htaccess
3. **Minimize CSS/JS**: Use minified versions in production
4. **Use CDN**: For better global performance
5. **Regular Backups**: Download participants.txt and uploads/ regularly

---

## Security Recommendations

1. **Change Default Password**: Update login credentials immediately
2. **Use HTTPS**: Enable SSL certificate (usually free with hosting)
3. **Limit File Types**: Only allow specific image formats
4. **Validate Input**: Always sanitize user input
5. **Regular Updates**: Keep PHP version updated
6. **Backup Data**: Regular backups of participants.txt and photos

---

## Maintenance

### Regular Tasks
- Monitor disk space usage
- Check error logs
- Backup participant data weekly
- Test all features monthly
- Update PHP version as needed

### Data Management
- Archive old participants.txt periodically
- Clean up unused photos
- Monitor upload directory size

---

## Support Resources

- **000webhost Forum**: https://www.000webhost.com/forum
- **InfinityFree Forum**: https://forum.infinityfree.net/
- **PHP Documentation**: https://www.php.net/docs.php
- **FileZilla Guide**: https://wiki.filezilla-project.org/

---

**Note**: This guide covers free hosting options suitable for academic projects. For production use, consider paid hosting with better support and resources.
