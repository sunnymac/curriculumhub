"""Build from a clean checkout with Python 3.9+. No network, upload or deployment."""
from pathlib import Path
import hashlib,re,sys,zipfile
root=Path(__file__).resolve().parents[1]
main=(root/'curriculumhub.php').read_text()
version=re.search(r'Version: (\d+\.\d+\.\d+)',main)[1]
tag='v'+version
if len(sys.argv)>1 and sys.argv[1]!=tag: sys.exit('Tag mismatch')
for path,key in [('curriculumhub.php',"'CHUB_VERSION','"+version+"'"),('readme.txt','Stable tag: '+version),('CITATION.cff','version: "'+version+'"'),('CHANGELOG.md','## '+version+' ')]:
    if key not in (root/path).read_text(): sys.exit('Version mismatch in '+path)
names=['LICENSE','readme.txt','curriculumhub.php']+['includes/'+n+'.php' for n in ['model','admin','migration','public']]+['assets/'+n for n in ['admin.css','public.css','columns.js','review.js','admin.js','public.js','xlsx.js']]
out=root/'dist'
out.mkdir(exist_ok=True)
archive=out/f'CurriculumHub-{tag}-WordPress.zip'
with zipfile.ZipFile(archive,'w') as z:
    for n in sorted(names):
        info=zipfile.ZipInfo('curriculumhub/'+n)
        info.create_system=3
        info.external_attr=0o100644<<16
        z.writestr(info,(root/n).read_bytes(),compress_type=zipfile.ZIP_DEFLATED)
with zipfile.ZipFile(archive) as z:
    assert not z.testzip() and len(z.namelist())==len(names)
line=hashlib.sha256(archive.read_bytes()).hexdigest()+'  '+archive.name
(out/'SHA256SUMS.txt').write_text(line+'\n')
print(line)
