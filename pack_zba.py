import os,sys,base64,gzip,xml.etree.ElementTree as ET
from xml.sax.saxutils import escape
base=sys.argv[1]; out=sys.argv[2]
root=ET.parse(os.path.join(base,'theme.xml')).getroot()
def t(tag):
    e=root.find(tag); return e.text if e is not None and e.text else ''
def sub(p,tag):
    e=root.find(f'{p}/{tag}'); return e.text if e is not None and e.text else ''
s='<?xml version="1.0" encoding="utf-8"?><app version="php" type="theme">'
for tag in ['id','name','url','note','description','path','include','level']:
    s+=f'<{tag}>{escape(t(tag))}</{tag}>'
for p in ['author','source']:
    s+=f'<{p}>'+''.join(f'<{tag}>{escape(sub(p,tag))}</{tag}>' for tag in ['name','email','url'])+f'</{p}>'
for tag in ['adapted','version','pubdate','modified','price','phpver']:
    s+=f'<{tag}>{escape(t(tag))}</{tag}>'
s+='<advanced>'+''.join(f'<{tag}>{escape(sub("advanced",tag))}</{tag}>' for tag in ['dependency','rewritefunctions','existsfunctions','conflict'])+'</advanced>'
s+='<sidebars>'+''.join(f'<sidebar{i}>{escape(sub("sidebars",f"sidebar{i}"))}</sidebar{i}>' for i in range(1,10))+'</sidebars>\n'
for dirpath,dirs,files in os.walk(base):
    dirs.sort(); rel=os.path.relpath(dirpath,base)
    if rel!='.': s+=f'<folder><path>SugarBlog/{rel}/</path></folder>\n'
    for fn in sorted(files):
        if fn.startswith('更新说明'): continue
        relp=fn if rel=='.' else f'{rel}/{fn}'
        data=open(os.path.join(dirpath,fn),'rb').read()
        s+=f'<file><path>SugarBlog/{relp}</path><stream>{base64.b64encode(data).decode()}</stream></file>\n'
s+='<verify>'+base64.b64encode(b'\n').decode()+'</verify></app>'
open(out,'wb').write(s.encode() if '--no-gzip' in sys.argv else gzip.compress(s.encode(),9))
print('packed',t('version'))
