;<?php http_response_code(403); /*
; config file for PrivateBin
;
; An explanation of each setting can be found online at https://github.com/PrivateBin/PrivateBin/wiki/Configuration.

[main]
name = "ns1.sh Paste"
basepath = "https://ns1.sh/"
discussion = true
opendiscussion = false
password = true
fileupload = true
burnafterreadingselected = false
defaultformatter = "plaintext"
sizelimit = 10000000
templateselection = false
template = "bootstrap5"
notice = "End-to-end encrypted pastebin. All data is encrypted/decrypted in your browser."
languageselection = false
languagedefault = "en"
qrcode = true

[expire]
default = "1week"

[expire_options]
5min = 300
10min = 600
1hour = 3600
1day = 86400
1week = 604800
1month = 2592000
1year = 31536000
never = 0

[formatter_options]
plaintext = "Plain Text"
syntaxhighlighting = "Source Code"
markdown = "Markdown"

[traffic]
limit = 10

[purge]
limit = 300
batchsize = 10

[model]
class = Filesystem
[model_options]
dir = PATH "data"

; */ ?>
