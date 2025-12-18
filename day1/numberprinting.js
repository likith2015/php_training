
let n=Number(prompt("enter the number"));

console.log(printnum(1));
function printnum(i){
if(i==n)
    return n;
else
{
    console.log(i);
   return printnum(i+1);
    
}

}





// }