function primenumber(){
    let n=parseInt(document.getElementById("inp").value);
    
    let isPrime=true;
    let result=document.getElementById("result");
    for(let i=2;i<n;i++){
        if(n%i===0)
            isPrime=false;
    }

    if(isPrime==true)
        result.innerHTML=`${n} is a prime number`;
    else
        result.innerHTML=`${n} is not a prime number`;

        
}
