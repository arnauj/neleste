import{z as l,A as B,B as v}from"./app-core.570a5616.js";import{h as i}from"./utils.7726946a.js";import{A as d}from"./icon.6cb20ef1.js";import{_ as $}from"./vendor-other.49e2dbfb.js";import"./vendor-vue-ui.8161fec3.js";import"./vendor-lodash.c7982288.js";const{addFilter:k}=window.wp.hooks,{BlockControls:b}=window.wp.blockEditor,{Button:u,ToolbarGroup:I,ToolbarButton:E}=window.wp.components,{Fragment:p,createRoot:x,flushSync:y,render:T,unmountComponentAtNode:G}=window.wp.element,{createHigherOrderComponent:w}=window.wp.compose,{select:f,useSelect:C}=window.wp.data,S="all-in-one-seo-pack",m={generateWithAI:$("Generate with AI",S),editWithAI:$("Edit with AI",S)};let _=!1,h=!1;const A=(o,t)=>{if(x&&y){const e=x(t);return y(()=>{e.render(o)}),()=>e.unmount()}return T(o,t),()=>G(t)},g=(o,t={})=>{window.aioseoBus.$emit("do-post-settings-main-tab-change",{name:"aiContent"}),o.classList.add("is-busy"),o.disabled=!0;const e=v(),n=l();setTimeout(()=>{n.initiator=t?.initiator,(!n.initiator||!n.initiator.slug)&&n.resetInitiator(),e.isModalOpened="image-generator",o.classList.remove("is-busy"),o.disabled=!1},500)},P=()=>{l().extend.imageBlockToolbar&&(_||(k("editor.BlockEdit","aioseo/extend-image-block-toolbar",w(t=>e=>{const n=e.name==="core/image"&&e.attributes?.url,a=C(r=>!n||!e.attributes?.id?null:r("core").getEntityRecord("postType","attachment",e.attributes.id)||null,[`media-${e.attributes.id}`]);return n?i`
				<${p}>
					<${b}>
						<${I}>
							<${E}
								icon=${d}
								iconSize=${24}
								label=${m.editWithAI}
								onClick=${r=>{g(r.currentTarget,{initiator:{slug:"image-block-toolbar",wpMedia:a}})}}
								style=${{maxHeight:"90%",alignSelf:"center",padding:"0"}}
							/>
						</${I}>
					</${b}>

					<${t} ...${e} />
				</${p}>`:i`<${t} ...${e} />`},"extendImageBlockToolbar")),_=!0))},H=()=>{if(!l().extend.imageBlockPlaceholder)return;const t=f("core/block-editor").getSelectedBlock();!t||t.name!=="core/image"||t.attributes?.url||setTimeout(()=>{const n=B().getElementById(`block-${t.clientId}`),a=n?.querySelector(".components-form-file-upload");if(!a||n?.querySelector(".aioseo-ai-image-generator-btn"))return;const r=document.createElement("div"),s=A(i`
				<${u}
					className=${"aioseo-ai-image-generator-btn"}
					variant=${"secondary"}
					icon=${d}
					iconSize=${"20"}
					__next40pxDefaultSize=${!0}
				>
					${m.generateWithAI}
				</${u}>`,r),c=r.firstChild?.cloneNode(!0);c&&(a.after(c),c.addEventListener("click",()=>{g(c,{initiator:{slug:"image-block-placeholder"}})})),s(),r.remove()})},F=()=>{h||(h=!0,k("editor.PostFeaturedImage","aioseo/extend-featured-image-field",w(o=>t=>t.field?i`
					<div style=${{display:"flex",gap:"8px",alignItems:"flex-start"}}>
						<div style=${{flex:"1",minWidth:"0"}}>
							<${o} ...${t} />
						</div>
						${!t.featuredImageId&&i`
							<${u}
								className=${"aioseo-ai-image-generator-btn-featured-image"}
								variant=${"secondary"}
								icon=${d}
								iconSize=${"20"}
								__next40pxDefaultSize=${!0}
								label=${m.generateWithAI}
								onClick=${e=>g(e.currentTarget,{initiator:{slug:"featured-image-btn"}})}
							/>`}
					</div>`:i`<${o} ...${t} />`,"aioseoExtendFeaturedImageField")))},R=()=>{if(!l().extend.featuredImageButton||(F(),f("core/edit-post").getActiveGeneralSidebarName()!=="edit-post/document"))return;if(f("core/editor").getEditedPostAttribute("featured_media")){document.querySelector(".editor-post-featured-image__container .aioseo-ai-image-generator-btn-featured-image")?.remove();return}setTimeout(()=>{const e=document.querySelector(".editor-post-featured-image__container"),n=e?.querySelector("button");if(!n||e?.querySelector(".aioseo-ai-image-generator-btn-featured-image"))return;e.style.display="flex",e.style.gap="8px";const a=document.createElement("div"),r=A(i`
				<${u}
					className=${"aioseo-ai-image-generator-btn-featured-image"}
					variant=${"secondary"}
					icon=${d}
					iconSize=${"20"}
					__next40pxDefaultSize=${!0}
					title=${m.generateWithAI}
				/>`,a),s=a.firstChild?.cloneNode(!0);s&&(n.after(s),s.addEventListener("click",()=>{g(s,{initiator:{slug:"featured-image-btn"}})})),r(),a.remove()})};export{R as extendFeaturedImageButton,H as extendImageBlockPlaceholder,P as extendImageBlockToolbar};
