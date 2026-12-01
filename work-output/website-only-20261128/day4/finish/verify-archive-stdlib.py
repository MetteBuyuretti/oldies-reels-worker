"""Bounded anonymous visitor acceptance; Python standard library only."""
import datetime, json, sys, urllib.request
from html.parser import HTMLParser
from zoneinfo import ZoneInfo

class Page(HTMLParser):
    def __init__(self):
        super().__init__(convert_charrefs=True)
        self.lang=''; self.canonical=[]; self.hreflang={}; self.h1=[]
        self.in_h1=False; self.in_main=False; self.text=[]; self.images=[]; self.ignore=False
    def handle_starttag(self,tag,attrs):
        a=dict(attrs)
        if tag=='html': self.lang=a.get('lang','')
        if tag=='main': self.in_main=True
        if tag=='h1': self.in_h1=True; self.h1.append('')
        if tag in ('style','script'): self.ignore=True
        if tag=='link':
            if a.get('rel')=='canonical': self.canonical.append(a.get('href'))
            if a.get('hreflang'): self.hreflang[a['hreflang']]=a.get('href')
        if tag=='img' and self.in_main: self.images.append({'src':a.get('src'),'alt':a.get('alt')})
    def handle_endtag(self,tag):
        if tag=='main': self.in_main=False
        if tag=='h1': self.in_h1=False
        if tag in ('style','script'): self.ignore=False
    def handle_data(self,data):
        if self.ignore: return
        if self.in_h1: self.h1[-1]+=data
        if self.in_main: self.text.append(data)

def fetch(url):
    req=urllib.request.Request(url,headers={'User-Agent':'OldiesWebsiteAcceptance/1.0'})
    with urllib.request.urlopen(req,timeout=25) as r:
        return r.status,r.url,r.headers,r.read()

out=[]
for row in json.load(open(sys.argv[1])):
    url=row['live']['link']; status,final,headers,raw=fetch(url)
    page=Page(); page.feed(raw.decode('utf-8')); text=' '.join(page.text)
    checks={'http200':status==200,'no_redirect':final==url,'self_canonical':page.canonical==[url],
        'one_h1':len(page.h1)==1,'en_html':page.lang.startswith('en'),
        'tr_hreflang':bool(page.hreflang.get('tr')),'en_hreflang_self':page.hreflang.get('en')==url,
        'main_full':len(text)>1500,'archive_note':all(x in text for x in ('Archive report','English translation','December 1, 2026')),
        'image_present':bool(page.images),'saved_body_exact':row['body']==row['live']['content']}
    image_status=None; image_type=None
    if page.images:
        image_status,_,ih,ib=fetch(page.images[0]['src']); image_type=ih.get('Content-Type','')
        checks['first_image_downloads']=image_status==200 and image_type.startswith('image/') and len(ib)>100
    tr_status=None; tr_canonical=[]; tr_hreflang={}
    if page.hreflang.get('tr'):
        tr_status,_,_,tr_raw=fetch(page.hreflang['tr']); tr=Page();tr.feed(tr_raw.decode('utf-8'))
        tr_canonical=tr.canonical;tr_hreflang=tr.hreflang
        checks['tr_http200']=tr_status==200
        checks['reciprocal_hreflang']=tr_hreflang.get('en')==url
    out.append({'tr_id':row['tr_id'],'en_id':row['en_id'],'url':url,'status':status,'final':final,
        'canonical':page.canonical,'hreflang':page.hreflang,'h1':[x.strip() for x in page.h1],
        'main_chars':len(text),'images':page.images,'first_image_status':image_status,'first_image_type':image_type,
        'tr_status':tr_status,'tr_canonical':tr_canonical,'tr_hreflang':tr_hreflang,'checks':checks,'pass':all(checks.values())})
result={'checked_at':datetime.datetime.now(ZoneInfo('Europe/Istanbul')).isoformat(),
    'scope':'Anonymous public HTTP/HTML, first-image download and reciprocal hreflang; no browser rendering or Google index claim',
    'pages':out,'passed':sum(x['pass'] for x in out),'total':len(out)}
json.dump(result,open(sys.argv[2],'w'),ensure_ascii=False,indent=2)
print(json.dumps(result,ensure_ascii=False,indent=2))
sys.exit(0 if result['passed']==result['total'] else 1)
