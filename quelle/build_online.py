import os
HERE=os.path.dirname(os.path.abspath(__file__))
# Baut die Online-Fassung index.html aus der gemeinsamen Quelle knistern.html
s=open(os.path.join(HERE,'knistern.html')).read()
def rep(a,b):
    global s
    assert s.count(a)==1,(s.count(a),a[:90]);s=s.replace(a,b)
rep('const CFG={gate:false,age:false,legal:false,pwa:false,api:"api/activate.php",buy:"kaufen.html"};','const CFG={gate:true,age:true,legal:true,pwa:true,api:"api/activate.php",buy:"kaufen.html"}; // buy: Adresse eurer Kaufseite')
rep('<title>Knistern</title>','''<title>Knistern</title>
<meta name="description" content="Knistern: das Partyspiel für offene Abende mit 2 bis 12 Erwachsenen. Läuft auf Handy und PC.">
<meta name="robots" content="noindex">
<meta name="theme-color" content="#13070d">
<link rel="manifest" href="manifest.webmanifest">
<link rel="icon" href="icons/icon-192.png" type="image/png">
<link rel="apple-touch-icon" href="icons/apple-touch-icon.png">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">''')
g='''<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;1,9..144,500;1,9..144,600&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">'''
ff=[("Fraunces",w,st,f"fraunces-latin-{w}-{st}.woff2") for w in (500,600) for st in ("normal","italic")]+[("Plus Jakarta Sans",w,"normal",f"plus-jakarta-sans-latin-{w}-normal.woff2") for w in (400,600,700,800)]
rep(g,"<style>\n"+"\n".join(f'@font-face{{font-family:"{n}";font-style:{st};font-weight:{w};font-display:swap;src:url(fonts/{f}) format("woff2")}}' for n,w,st,f in ff)+"\n</style>")
rep('const LIB={mammoth:"https://cdn.jsdelivr.net/npm/mammoth@1.6.0/mammoth.browser.min.js",pdf:"https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.min.js",pdfw:"https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.worker.min.js"};','const LIB={mammoth:"lib/mammoth.browser.min.js",pdf:"lib/pdf.min.js",pdfw:"lib/pdf.worker.min.js"};')
s=s.replace('Die Lesehilfe für dieses Format konnte nicht geladen werden. Bitte Internetverbindung prüfen oder die Datei als .txt speichern.','Die Lesehilfe für dieses Format konnte nicht geladen werden. Bitte die Seite einmal mit Internetverbindung öffnen oder die Datei als .txt speichern.')
assert "googleapis" not in s and "jsdelivr" not in s
open(os.path.join(HERE,'..','online-verkauf','index.html'),'w').write(s);print("online index ok")
